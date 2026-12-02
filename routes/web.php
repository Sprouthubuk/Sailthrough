<?php

use Illuminate\Support\Facades\Route;

/*
| The public website is a static Astro build copied into /public by the
| deploy script, and the web server serves those files directly.
| This fallback covers servers that hand every request to PHP: it returns
| the matching static page, or the 404 page.
*/
// The About page was merged into the home page; keep old links and bookmarks working.
Route::permanentRedirect('/about', '/');

Route::fallback(function () {
    $path = trim(request()->path(), '/');

    if (str_contains($path, '..')) {
        abort(404);
    }

    $file = public_path(($path === '' ? '' : $path.'/').'index.html');

    if (is_file($file)) {
        return response()->file($file, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    $notFound = public_path('404.html');

    return is_file($notFound)
        ? response(file_get_contents($notFound), 404)->header('Content-Type', 'text/html; charset=UTF-8')
        : abort(404);
});
