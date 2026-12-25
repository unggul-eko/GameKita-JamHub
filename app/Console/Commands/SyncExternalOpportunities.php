<?php

namespace App\Console\Commands;

use App\Models\EventSource;
use App\Models\EventSyncLog;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

#[Signature('opportunities:sync-external {--trigger=manual : manual atau scheduled}')]
#[Description('Sinkronkan lomba eksternal dari API JSON sumber aktif')]
class SyncExternalOpportunities extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            $this->error('Tidak ada akun Admin untuk mencatat sumber impor.');

            return self::FAILURE;
        }

        foreach (EventSource::where('active', true)->get() as $source) {
            $log = EventSyncLog::create([
                'event_source_id' => $source->id,
                'trigger' => $this->option('trigger') === 'scheduled' ? 'scheduled' : 'manual',
                'status' => 'running',
                'started_at' => now(),
            ]);

            try {
                $response = Http::timeout(15)->retry(2, 500)->acceptJson()->get($source->base_url);

                if (! $response->successful()) {
                    throw new \RuntimeException('HTTP '.$response->status());
                }

                $payload = $response->json();
                $items = $payload['data'] ?? $payload['events'] ?? $payload['items'] ?? $payload;

                if (! is_array($items)) {
                    throw new \RuntimeException('Format JSON tidak dikenali.');
                }

                $imported = 0;

                foreach ($items as $item) {
                    if (! is_array($item)) {
                        continue;
                    }

                    $title = $item['title'] ?? $item['name'] ?? null;
                    $officialUrl = $item['url'] ?? $item['registration_url'] ?? $item['source_url'] ?? null;

                    if (! is_string($title) || trim($title) === '') {
                        continue;
                    }

                    $identifier = (string) ($item['id'] ?? $item['slug'] ?? $officialUrl ?? Str::slug($title));
                    $slug = Str::slug($title.' '.$source->name.' '.$identifier);

                    $opportunity = Opportunity::where('source_name', $source->name)
                        ->where(function ($query) use ($identifier, $officialUrl): void {
                            $query->where('source_identifier', $identifier);
                            if (is_string($officialUrl) && $officialUrl !== '') {
                                $query->orWhere('source_url', $officialUrl);
                            }
                        })
                        ->first();

                    $attributes = [
                        'created_by' => $admin->id,
                        'title' => $title,
                        'slug' => $slug,
                        'category' => 'game_jam',
                        'source_type' => 'external',
                        'participation_mode' => 'team',
                        'status' => 'pending_verification',
                        'organizer' => $item['organizer'] ?? $item['host'] ?? $source->name,
                        'description' => (string) ($item['description'] ?? 'Lomba eksternal diimpor otomatis dari '.$source->name.'.'),
                        'eligibility' => $item['eligibility'] ?? null,
                        'format' => $item['format'] ?? null,
                        'location' => $item['location'] ?? null,
                        'starts_at' => $this->parseDate($item['starts_at'] ?? $item['start_date'] ?? null),
                        'ends_at' => $this->parseDate($item['ends_at'] ?? $item['end_date'] ?? null),
                        'registration_deadline' => $this->parseDate($item['registration_deadline'] ?? $item['deadline'] ?? null),
                        'registration_url' => is_string($officialUrl) ? $officialUrl : null,
                        'source_name' => $source->name,
                        'source_url' => is_string($officialUrl) ? $officialUrl : $source->base_url,
                        'source_identifier' => $identifier,
                        'verified' => false,
                    ];

                    if ($opportunity) {
                        $opportunity->update($attributes);
                    } else {
                        Opportunity::create($attributes);
                    }

                    $imported++;
                }

                $source->update(['last_synced_at' => now()]);
                $log->update([
                    'status' => 'success',
                    'imported_count' => $imported,
                    'finished_at' => now(),
                ]);

                $this->info($source->name.': '.$imported.' data diproses.');
            } catch (\Throwable $exception) {
                $log->update([
                    'status' => 'failed',
                    'error_summary' => $exception->getMessage(),
                    'finished_at' => now(),
                ]);

                $this->error($source->name.': '.$exception->getMessage());
            }
        }

        return self::SUCCESS;
    }

    private function parseDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            return null;
        }
    }
}
