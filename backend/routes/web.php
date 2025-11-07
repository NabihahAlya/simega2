<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

Route::get('/image/{encryptedPath}', function($encryptedPath) {
    try {
            $decrypted = Crypt::decrypt($encryptedPath);
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        abort(404, 'File not found or invalid encryption.');
    }

    $decrypted = ltrim($decrypted, '/storage/');
    $decrypted = 'app/public/' . $decrypted;

    if (file_exists(storage_path($decrypted))) {
        return response()->file(storage_path($decrypted));
    }
    abort(404, 'File not found.');
});
