<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductFormat;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $purchases = Purchase::query()->with(['supplier:id,name', 'creator:id,name']);
        if ($search = $filters['search'] ?? null) {
            $purchases->where(fn (Builder $query) => $query
                ->where('reference', 'like', "%{$search}%")
                ->orWhereHas('supplier', fn (Builder $supplier) => $supplier->where('name', 'like', "%{$search}%")));
        }
        if ($supplierId = $filters['supplier_id'] ?? null) {
            $purchases->where('supplier_id', $supplierId);
        }
        if ($from = $filters['date_from'] ?? null) {
            $purchases->whereDate('purchase_date', '>=', $from);
        }
        if ($to = $filters['date_to'] ?? null) {
            $purchases->whereDate('purchase_date', '<=', $to);
        }

        return view('admin.purchases.index', [
            'purchases' => $purchases->latest('purchase_date')->paginate(15)->withQueryString(),
            'suppliers' => Supplier::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        return view('admin.purchases.create', [
            'suppliers' => Supplier::query()->where('status', 'actif')->orderBy('name')->get(),
            'formats' => ProductFormat::query()
                ->with('product:id,name')
                ->where('status', 'actif')
                ->orderBy('product_id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
            'reference' => ['nullable', 'string', 'max:255', 'unique:purchases,reference'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_format_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('product_formats', 'id')->whereNull('deleted_at'),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $purchase = DB::transaction(function () use ($validated, $request): Purchase {
            $formatIds = collect($validated['items'])->pluck('product_format_id');
            if (ProductFormat::query()->whereIn('id', $formatIds)->count() !== $formatIds->unique()->count()) {
                throw ValidationException::withMessages(['items' => 'Un format sélectionné est indisponible.']);
            }

            $items = collect($validated['items'])->map(function (array $item): array {
                $lineTotal = round((float) $item['unit_cost'] * $item['quantity'], 2);

                return [
                    'product_format_id' => $item['product_format_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => round((float) $item['unit_cost'], 2),
                    'line_total' => $lineTotal,
                ];
            });

            $purchase = Purchase::query()->create([
                'supplier_id' => $validated['supplier_id'],
                'created_by' => $request->user()->id,
                'reference' => $validated['reference'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'status' => 'brouillon',
                'total' => round((float) $items->sum('line_total'), 2),
                'notes' => $validated['notes'] ?? null,
            ]);
            $purchase->items()->createMany($items->all());

            return $purchase;
        });

        return redirect()->route('admin.purchases.show', $purchase)
            ->with('success', 'L’achat a été enregistré en brouillon. Aucun stock n’a été modifié.');
    }

    public function show(Purchase $purchase): View
    {
        return view('admin.purchases.show', [
            'purchase' => $purchase->load([
                'supplier', 'creator:id,name', 'items.format.product:id,name',
            ]),
        ]);
    }
}
