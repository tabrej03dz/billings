<?php

use Illuminate\Support\Facades\Route;

Route::get('/{group}/{slug}.html', function (
    string $group,
    string $slug
) {

    $view = 'frontend.static.' . $group . '.' . $slug;

    abort_unless(view()->exists($view), 404);

    return view($view);

})
    ->where('group', 'blog|tools|billing-software')
    ->where('slug', '[a-z0-9-]+')
    ->name('frontend.static.page');