<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255']]);
        $suppliers = Supplier::query()
            ->withCount('purchases')
            ->withSum('purchases as purchases_total', 'total');

        if ($search = $filters['search'] ?? null) {
            $suppliers->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        return view('admin.suppliers.index', [
            'suppliers' => $suppliers->orderBy('name')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.suppliers.form', ['supplier' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $supplier = Supplier::query()->create($this->validated($request));

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('success', 'Le fournisseur a été créé.');
    }

    public function show(Supplier $supplier): View
    {
        return view('admin.suppliers.show', [
            'supplier' => $supplier,
            'purchases' => $supplier->purchases()
                ->with('creator:id,name')
                ->latest('purchase_date')
                ->paginate(10),
        ]);
    }

    public function edit(Supplier $supplier): View
    {
        return view('admin.suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->validated($request));

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('success', 'Le fournisseur a été mis à jour.');
    }

    public function archive(Supplier $supplier): RedirectResponse
    {
        $supplier->update(['status' => 'archive']);
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Le fournisseur a été archivé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:actif,archive'],
        ]);
    }
}
