<?php

namespace App\Http\Controllers\Public;

use App\Http\Requests\Public\StoreCheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\PublicCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends StorefrontController
{
    public function __construct(
        private readonly CartService $cart,
        private readonly PublicCheckoutService $checkout,
    ) {}

    public function create(): View|RedirectResponse
    {
        try {
            $cart = $this->cart->checkoutSummary();
        } catch (ValidationException $exception) {
            return redirect()
                ->route('public.cart.index')
                ->with('error', $exception->validator->errors()->first());
        }

        return $this->render('public.checkout.create', compact('cart'));
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $order = $this->checkout->createOrder($request->validated());

        $this->cart->clear();
        $request->session()->put('public_order_confirmation', $order->number);

        return redirect(URL::temporarySignedRoute(
            'public.orders.confirmation',
            now()->addDay(),
            ['order' => $order->number],
        ));
    }

    public function confirmation(Order $order): View
    {
        abort_unless(
            $order->origin === Order::ORIGIN_PUBLIC
            && session('public_order_confirmation') === $order->number,
            404,
        );

        $order->load(['client', 'items']);

        return $this->render('public.checkout.confirmation', compact('order'));
    }
}
