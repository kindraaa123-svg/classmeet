<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;

abstract class Controller
{
    protected function renderPage(string $contentView, array $data = []): View
    {
        return view('all.app', array_merge($data, [
            'contentView' => $contentView,
            'setting' => Setting::first(),
        ]));
    }
}
