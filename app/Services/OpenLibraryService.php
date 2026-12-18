<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenLibraryService
{
    public function search(string $query = 'laravel'): array
    {
        $response = Http::acceptJson()
            ->timeout(10)
            ->get('https://openlibrary.org/search.json', [
                'q' => $query,
                'fields' => 'key,title,author_name,first_publish_year',
                'limit' => 10,
            ]);

        return $response->throw()->json('docs', []);
    }
}