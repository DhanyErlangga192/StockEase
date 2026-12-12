@extends('layouts.app')

@section('title', 'Stock Transactions')
@section('page-title', 'Stock Transactions')

@section('content')

<style>
    .transaction-description {
        color: #94a3b8 !important;
    }

    .transaction-count {
        color: #94a3b8 !important;
    }

    .transaction-table {
        --bs-table-bg: transparent;
        --bs-table-color: #ffffff;
        --bs-table-border-color: #26344d;
        --bs-table-hover-bg: rgba(37, 99, 235, 0.08);
        --bs-table-hover-color: #ffffff;

        color: #ffffff;
        margin-bottom: 0;
    }

    .transaction-table thead th {
        background-color: transparent;
        color: #ffffff;
        border-bottom: 1px solid #26344d;
        white-space: nowrap;
    }

    .transaction-table tbody td {
        background-color: transparent;
        color: #ffffff;
        border-color: #26344d;
    }

    .transaction-table tbody tr:hover td {
        background-color: rgba(37, 99, 235, 0.08);
    }

    /* StockEase Pagination */
    .stockease-pagination {
        margin-top: 1.5rem;
    }

    .stockease-pagination .pagination {
        margin-bottom: 0;
    }

    .stockease-pagination .small,
    .stockease-pagination p {
        color: #94a3b8 !important;
        margin-bottom: 0;
    }

    .stockease-pagination .page-link {
        background-color: #172338;
        color: #cbd5e1;
        border-color: #26344d;
        min-width: 42px;
        text-align: center;
        transition: all 0.2s ease;
    }

    .stockease-pagination .page-link:hover {
        background-color: #263b5c;
        color: #ffffff;
        border-color: #3b82f6;
    }

    .stockease-pagination .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        z-index: 1;
    }

    .stockease-pagination .page-item.disabled .page-link {
        background-color: #111c2e;
        color: #64748b;
        border-color: #26344d;
    }

    .stockease-pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.2);
    }

    .stockease-pagination .page-link svg {
        width: 16px;
        height: 16px;
        display: inline-block;
        vertical-align: middle;
    }

    @media (max-width: 576px) {
        .stockease-pagination {
            align-items: flex-start !important;
        }

        .stockease-pagination nav {
            max-width: 100%;
            overflow-x: auto;
        }
    }
</style>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Stock Transactions</h2>

            <p class="transaction-description mb-0">
                Monitor all incoming and outgoing stock transactions.
            </p>
        </div>

        <a href="{{ route('stock-transactions.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Transaction
        </a>
    </div>

    {{-- Notifications --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Transaction List --}}
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-semibold mb-0">
                Transaction History
            </h5>

            <span class="transaction-count">
                {{ $transactions->total() }} transactions found
            </span>

        </div>

        <div class="table-responsive">

            <table class="table transaction-table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Item</th>
                        <th>Item Code</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>User</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($transactions as $transaction)

                        <tr>

                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="fw-semibold">
                                {{ $transaction->item->name }}
                            </td>

                            <td>
                                {{ $transaction->item->item_code }}
                            </td>

                            <td>
                                @if ($transaction->type === 'in')
                                    <span class="badge bg-success">
                                        Stock In
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Stock Out
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ number_format($transaction->quantity) }}
                                {{ $transaction->item->unit }}
                            </td>

                            <td>
                                {{ $transaction->user->name }}
                            </td>

                            <td>
                                {{ $transaction->notes ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <h6 class="transaction-description mb-2">
                                    No Transactions Found
                                </h6>

                                <p class="transaction-description mb-3">
                                    No stock transactions have been recorded yet.
                                </p>

                                <a href="{{ route('stock-transactions.create') }}"
                                    class="btn btn-primary btn-sm">
                                    Create First Transaction
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="stockease-pagination d-flex justify-content-between align-items-center flex-wrap gap-3">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

@endsection