<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/internal/release-health', function () {
    $revision = base_path('revision');
    $sha = is_readable($revision) ? trim(file_get_contents($revision)) : '';
    try {
        $ready = preg_match('/^[a-f0-9]{40}$/D', $sha) === 1
            && DB::table('migrations')->where('migration', '2014_10_12_000000_create_users_table')->exists()
            && is_writable(storage_path('framework/views'));
    } catch (Throwable $error) {
        $ready = false;
    }

    return response()->json([
        'ready' => $ready,
        'sha' => $ready ? $sha : null,
    ], $ready ? 200 : 503, ['Cache-Control' => 'no-store']);
});
