<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Book;
use App\Models\SyncLog;
use App\Services\OpenLibraryService;

class SyncBooksJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $query = 'laravel')
    {
    }

    public function handle(OpenLibraryService $service): void
    {
        $startedAt = now()->startOfSecond();

        $log = SyncLog::create([
            'started_at' => $startedAt,
        ]);

        $fetched = 0;
        $inserted = 0;
        $updated = 0;
        $error = null;

        try {
            $books = $service->search($this->query);
            $fetched = count($books);

            foreach ($books as $item) {
                if (empty($item['key']) || empty($item['title'])) {
                    continue;
                }

                $data = [
                    'title' => mb_substr($item['title'], 0, 255),
                    'author_name' => isset($item['author_name'])
                        ? mb_substr(implode(', ', $item['author_name']), 0, 255)
                        : null,
                    'first_publish_year' => $item['first_publish_year'] ?? null,
                    'synced_at' => $startedAt,
                ];

                $book = Book::firstOrCreate(
                    ['external_id' => $item['key']],
                    $data
                );

                if ($book->wasRecentlyCreated) {
                     $inserted++;
                    continue;
                }

                $updated += Book::whereKey($book->id)
                    ->where(function ($query) use ($startedAt) {
                        $query->whereNull('synced_at')
                            ->orWhere('synced_at', '<', $startedAt);
                    })
                    ->update($data);
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
            throw $e;
        } finally {
            $log->update([
                'finished_at' => now(),
                'total_fetched' => $fetched,
                'total_inserted' => $inserted,
                'total_updated' => $updated,
                'error_message' => $error,
            ]);
        }
    }
}