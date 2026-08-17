<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'in:available,low,out'],
            'product_id' => ['nullable', 'exists:products,id'],
        ]);

        $formats = ProductFormat::query()->with('product:id,name');
        if ($search = $filters['search'] ?? null) {
            $formats->where(fn (Builder $query) => $query
                ->where('label', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhereHas('product', fn (Builder $product) => $product->where('name', 'like', "%{$search}%")));
        }
        if ($productId = $filters['product_id'] ?? null) {
            $formats->where('product_id', $productId);
        }
        match ($filters['state'] ?? null) {
            'out' => $formats->where('stock_quantity', '<=', 0),
            'low' => $formats->where('stock_quantity', '>', 0)
                ->whereColumn('stock_quantity', '<=', 'stock_threshold'),
            'available' => $formats->whereColumn('stock_quantity', '>', 'stock_threshold'),
            default => null,
        };

        return view('admin.stock.index', [
            'formats' => $formats->orderBy('product_id')->paginate(20)->withQueryString(),
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
            'counts' => [
                'out' => ProductFormat::query()->where('stock_quantity', '<=', 0)->count(),
                'low' => ProductFormat::query()->where('stock_quantity', '>', 0)
                    ->whereColumn('stock_quantity', '<=', 'stock_threshold')->count(),
                'available' => ProductFormat::query()
                    ->whereColumn('stock_quantity', '>', 'stock_threshold')->count(),
            ],
        ]);
    }

    public function movements(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', 'in:entree,sortie,correction,reintegration'],
            'product_format_id' => ['nullable', 'exists:product_formats,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $movements = StockMovement::query()->with(['format.product:id,name', 'user:id,name']);
        if ($type = $filters['type'] ?? null) {
            $movements->where('type', $type);
        }
        if ($formatId = $filters['product_format_id'] ?? null) {
            $movements->where('product_format_id', $formatId);
        }
        if ($from = $filters['date_from'] ?? null) {
            $movements->whereDate('moved_at', '>=', $from);
        }
        if ($to = $filters['date_to'] ?? null) {
            $movements->whereDate('moved_at', '<=', $to);
        }

        return view('admin.stock.movements', [
            'movements' => $movements->latest('moved_at')->paginate(20)->withQueryString(),
            'formats' => ProductFormat::query()->with('product:id,name')->orderBy('product_id')->get(),
        ]);
    }
}
