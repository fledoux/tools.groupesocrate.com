<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/signatures-gmail', function (): View {
    $logoDirectory = public_path('assets/signature');
    $logos = [];

    if (File::isDirectory($logoDirectory)) {
        foreach (File::files($logoDirectory) as $file) {
            if (! $file->isLink() && in_array(strtolower($file->getExtension()), ['png', 'jpg', 'jpeg', 'gif'], true)) {
                $logos[] = $file->getFilename();
            }
        }

        natcasesort($logos);
    }

    return view('gmail-signatures', ['logos' => $logos]);
})->name('gmail-signatures');
