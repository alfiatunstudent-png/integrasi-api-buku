<?php

namespace App\Http\Controllers;

use App\Jobs\SyncBooksJob;
use App\Models\SyncLog;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class SyncController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'q' => 'sometimes|required|string|max:100',
        ]);

        try {
            SyncBooksJob::dispatchSync($data['q'] ?? 'laravel');

            return response()->json([
                'message' => 'Sinkronisasi berhasil',
            ], 200);

        } catch (ConnectionException | RequestException $e) {
            return response()->json([
                'message' => 'Sinkronisasi gagal. Periksa log.',
            ], 503);
        }
    }

    public function index()
    {
        return response()->json(
            SyncLog::latest('id')->get(),
            200
        );
    }
}