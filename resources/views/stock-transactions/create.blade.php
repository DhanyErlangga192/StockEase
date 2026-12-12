@extends('layouts.app')

@section('title', 'New Stock Transaction')
@section('page-title', 'New Stock Transaction')

@section('content')

<style>
    .transaction-form-card {
        background-color: #151f32;
        border: 1px solid #26344d;
        border-radius: 12px;
        padding: 28px;
    }

    .transaction-form-card .form-label {
        color: #ffffff;
    }

    .transaction-form-card .form-control,
    .transaction-form-card .form-select {
        background-color: #ffffff;
        color: #111827;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
    }

    .transaction-form-card .form-control:focus,
    .transaction-form-card .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.2);
    }

    .transaction-form-card .form-control::placeholder {
        color: #64748b;
    }

    .transaction-description {
        color: #94a3b8;
    }
</style>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">New Stock Transaction</h2>

        <p class="transaction-description mb-0">
            Record incoming or outgoing inventory stock.
        </p>
    </div>

    {{-- Transaction Form --}}
    <div class="transaction-form-card">

        <form action="{{ route('stock-transactions.store') }}" method="POST">
            @csrf

            {{-- Item --}}
            <div class="mb-3">

                <label for="item_id" class="form-label fw-semibold">
                    Select Item <span class="text-danger">*</span>
                </label>

                <select name="item_id" id="item_id"
                    class="form-select @error('item_id') is-invalid @enderror"
                    required>

                    <option value="">-- Select an item --</option>

                    @foreach ($items as $item)
                        <option value="{{ $item->id }}"
                            {{ old('item_id') == $item->id ? 'selected' : '' }}>

                            {{ $item->item_code }} - {{ $item->name }}
                            (Available: {{ $item->stock }} {{ $item->unit }})

                        </option>
                    @endforeach

                </select>

                @error('item_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            {{-- Transaction Type --}}
            <div class="mb-3">

                <label for="type" class="form-label fw-semibold">
                    Transaction Type <span class="text-danger">*</span>
                </label>

                <select name="type" id="type"
                    class="form-select @error('type') is-invalid @enderror"
                    required>

                    <option value="">-- Select transaction type --</option>

                    <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>
                        Stock In (Incoming)
                    </option>

                    <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>
                        Stock Out (Outgoing)
                    </option>

                </select>

                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            {{-- Quantity --}}
            <div class="mb-3">

                <label for="quantity" class="form-label fw-semibold">
                    Quantity <span class="text-danger">*</span>
                </label>

                <input type="number"
                    name="quantity"
                    id="quantity"
                    class="form-control @error('quantity') is-invalid @enderror"
                    value="{{ old('quantity') }}"
                    min="1"
                    placeholder="Enter transaction quantity"
                    required>

                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            {{-- Notes --}}
            <div class="mb-4">

                <label for="notes" class="form-label fw-semibold">
                    Notes
                </label>

                <textarea name="notes"
                    id="notes"
                    rows="3"
                    class="form-control @error('notes') is-invalid @enderror"
                    placeholder="Enter transaction notes (optional)">{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            {{-- Buttons --}}
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Save Transaction
                </button>

                <a href="{{ route('stock-transactions.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection