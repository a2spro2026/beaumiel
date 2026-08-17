<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'in:transport,emballage,achat,marketing,frais_generaux,autre'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $expenses = Expense::query()->with('recorder:id,name');
        if ($search = $filters['search'] ?? null) {
            $expenses->where('label', 'like', "%{$search}%");
        }
        if ($category = $filters['category'] ?? null) {
            $expenses->where('category', $category);
        }
        if ($from = $filters['date_from'] ?? null) {
            $expenses->whereDate('expense_date', '>=', $from);
        }
        if ($to = $filters['date_to'] ?? null) {
            $expenses->whereDate('expense_date', '<=', $to);
        }
        $total = (float) (clone $expenses)->sum('amount');

        return view('admin.expenses.index', [
            'expenses' => $expenses->latest('expense_date')->paginate(20)->withQueryString(),
            'total' => $total,
        ]);
    }

    public function create(): View
    {
        return view('admin.expenses.form', ['expense' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $expense = Expense::query()->create([
            ...$this->validated($request),
            'recorded_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.expenses.index')
            ->with('success', "La charge « {$expense->label} » a été créée.");
    }

    public function edit(Expense $expense): View
    {
        return view('admin.expenses.form', compact('expense'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));

        return redirect()->route('admin.expenses.index')
            ->with('success', 'La charge a été mise à jour.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:transport,emballage,achat,marketing,frais_generaux,autre'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
