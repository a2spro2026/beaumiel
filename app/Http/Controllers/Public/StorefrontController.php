<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\View\View;

abstract class StorefrontController extends Controller
{
    /**
     * @param  array<string, mixed>  $data
     */
    protected function render(string $view, array $data = []): View
    {
        return view($view, [
            ...$data,
            'publicSettings' => Setting::query()->pluck('value', 'key'),
            'cartCount' => app(CartService::class)->count(),
        ]);
    }
}
