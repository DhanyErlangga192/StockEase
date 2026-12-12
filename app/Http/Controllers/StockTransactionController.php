<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    // Maximum value for signed INT database columns
    private const MAX_INTEGER = 2147483647;

    // Stock Transactions
    public function index()
    {
        $transactions = StockTransaction::with(['item', 'user'])
            ->latest()
            ->paginate(10);

        return view('stock-transactions.index', compact('transactions'));
    }

    // New Stock Transaction
    public function create()
    {
        $items = Item::orderBy('name')->get();

        return view('stock-transactions.create', compact('items'));
    }

    // Store Stock Transaction
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . self::MAX_INTEGER,
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated) {

            $item = Item::whereKey($validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];

            // Check available stock before Stock Out
            if (
                $validated['type'] === 'out' &&
                $item->stock < $quantity
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock. Available stock: ' . $item->stock,
                ]);
            }

            // Prevent integer overflow during Stock In
            if (
                $validated['type'] === 'in' &&
                $item->stock > self::MAX_INTEGER - $quantity
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock exceeds the maximum allowed database value.',
                ]);
            }

            // Update item stock
            if ($validated['type'] === 'in') {
                $item->increment('stock', $quantity);
            } else {
                $item->decrement('stock', $quantity);
            }

            // Record stock transaction
            StockTransaction::create([
                'user_id' => Auth::id(),
                'item_id' => $item->id,
                'type' => $validated['type'],
                'quantity' => $quantity,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('stock-transactions.index')
            ->with('success', 'Stock transaction recorded successfully.');
    }

    // Transaction History
    public function history(Request $request)
    {
        // Validate search and filter inputs
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:in,out'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $query = StockTransaction::with(['item', 'user']);

        // Search by item name or item code
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->whereHas('item', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        // Filter by transaction type
        if (!empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        // Filter by start date
        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        // Filter by end date
        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $transactions = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaction-history.index', compact('transactions'));
    }
}