<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class OpenLibraryService
{
    public function search(string $query = 'laravel'): array
    {
        $response = Http::acceptJson()
            ->timeout(10)
            ->retry([1000, 2000], 0, function (\Throwable $exception) {
                return $exception instanceof ConnectionException
                    || (
                        $exception instanceof RequestException
                        && $exception->response->status() === 429
                    );
            })
            ->get('https://openlibrary.org/search.json', [
                'q' => $query,
                'fields' => 'key,title,author_name,first_publish_year',
                'limit' => 10,
            ]);

        return $response->throw()->json('docs', []);
    }
}