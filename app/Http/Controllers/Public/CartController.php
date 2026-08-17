<?php

namespace App\Http\Controllers\Public;

use App\Http\Requests\Public\AddCartItemRequest;
use App\Http\Requests\Public\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends StorefrontController
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return $this->render('public.cart.index', [
            'cart' => $this->cart->summary(),
        ]);
    }

    public function store(AddCartItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->cart->add(
            (int) $data['product_id'],
            (int) $data['product_format_id'],
            (int) $data['quantity'],
        );

        return redirect()
            ->route('public.cart.index')
            ->with('success', 'Produit ajouté au panier ✓');
    }

    public function update(UpdateCartItemRequest $request, int $productFormat): RedirectResponse
    {
        $this->cart->update($productFormat, (int) $request->validated('quantity'));

        return redirect()
            ->route('public.cart.index')
            ->with('success', 'La quantité a été mise à jour.');
    }

    public function destroy(int $productFormat): RedirectResponse
    {
        $this->cart->remove($productFormat);

        return redirect()
            ->route('public.cart.index')
            ->with('success', 'L’article a été retiré du panier.');
    }
}
