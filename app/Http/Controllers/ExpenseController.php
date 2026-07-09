<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category')->orderBy('date', 'desc');

        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $expenses = $query->take(1000)->get();
        $categories = ExpenseCategory::orderBy('name', 'asc')->get();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense = Expense::create($request->all());

        LogHelper::write('create', 'expenses', $expense->id, 'Mencatat pengeluaran baru: ' . $expense->name . ' sebesar Rp ' . number_format($expense->amount, 0, ',', '.'));

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::orderBy('name', 'asc')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense->update($request->all());

        LogHelper::write('update', 'expenses', $expense->id, 'Memperbarui catatan pengeluaran: ' . $expense->name);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $expense)
    {
        $expName = $expense->name;
        $expId = $expense->id;
        $expense->delete();

        LogHelper::write('delete', 'expenses', $expId, 'Menghapus catatan pengeluaran: ' . $expName);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dihapus!');
    }

    public function categories()
    {
        $categories = ExpenseCategory::withCount('expenses')->orderBy('name', 'asc')->get();
        return view('expenses.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
        ]);

        try {
            $category = ExpenseCategory::create($request->all());
            LogHelper::write('create', 'expense_categories', $category->id, 'Menambahkan kategori pengeluaran: ' . $category->name);
            return redirect()->route('expenses.categories')->with('success', 'Kategori pengeluaran berhasil ditambahkan!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Kategori pengeluaran dengan nama tersebut sudah ada.');
        }
    }

    public function destroyCategory($id)
    {
        $category = ExpenseCategory::findOrFail($id);
        
        if ($category->expenses()->exists()) {
            return redirect()->route('expenses.categories')->with('error', 'Kategori tidak dapat dihapus karena memiliki catatan pengeluaran terkait.');
        }

        $catName = $category->name;
        $catId = $category->id;
        $category->delete();

        LogHelper::write('delete', 'expense_categories', $catId, 'Menghapus kategori pengeluaran: ' . $catName);

        return redirect()->route('expenses.categories')->with('success', 'Kategori pengeluaran berhasil dihapus!');
    }
}
