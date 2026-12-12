@extends('layouts.app')

@section('title', 'Transaction History')
@section('page-title', 'Transaction History')

@section('content')

<style>
    .history-description {
        color: #94a3b8 !important;
    }

    .history-card {
        background: #151f32;
        border: 1px solid #26344d;
        border-radius: 12px;
        padding: 25px;
        min-width: 0;
    }

    .history-card .form-label {
        color: #ffffff;
        font-weight: 600;
    }

    .history-card .form-control,
    .history-card .form-select {
        background-color: #ffffff;
        color: #111827;
        border: 1px solid #cbd5e1;
    }

    .history-table {
        --bs-table-bg: transparent;
        --bs-table-color: #ffffff;
        --bs-table-border-color: #26344d;
        --bs-table-hover-bg: rgba(37, 99, 235, 0.08);
        --bs-table-hover-color: #ffffff;

        color: #ffffff;
        margin-bottom: 0;
        min-width: 950px;
    }

    .history-table thead th {
        color: #ffffff;
        border-bottom: 1px solid #26344d;
        white-space: nowrap;
        padding: 12px 10px;
    }

    .history-table tbody td {
        color: #ffffff;
        border-color: #26344d;
        padding: 12px 10px;
        vertical-align: middle;
    }

    .history-table tbody tr:hover td {
        background-color: rgba(37, 99, 235, 0.08);
    }

    .history-muted {
        color: #94a3b8;
    }

    .history-table-wrapper {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #475569 #151f32;
    }

    .history-table-wrapper::-webkit-scrollbar {
        height: 7px;
    }

    .history-table-wrapper::-webkit-scrollbar-track {
        background: #151f32;
    }

    .history-table-wrapper::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 10px;
    }

    .history-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* Validation Alert */
    .history-error-alert {
        border-radius: 10px;
        border: 1px solid #f87171;
    }

    .history-error-alert ul {
        padding-left: 20px;
        margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .history-card {
            padding: 18px;
        }

        .history-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .history-header h5 {
            font-size: 17px;
        }

        .history-muted {
            font-size: 13px;
        }

        .history-filter-buttons {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .history-card {
            padding: 14px;
            border-radius: 10px;
        }

        .history-card h5 {
            font-size: 16px;
        }

        .history-card .form-label {
            font-size: 13px;
        }

        .history-filter-buttons .btn {
            font-size: 13px;
        }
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

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Transaction History</h2>

        <p class="history-description mb-0">
            Search, filter, and review all inventory transactions.
        </p>
    </div>

    {{-- Validation Error Notification --}}
    @if ($errors->any())
        <div class="alert alert-danger history-error-alert alert-dismissible fade show mb-4"
            role="alert">

            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Filter Validation Failed
            </div>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>
    @endif

    {{-- Filter Section --}}
    <div class="history-card mb-4">

        <h5 class="fw-semibold mb-3">
            Search & Filter
        </h5>

        <form action="{{ route('transaction-history.index') }}" method="GET">

            <div class="row g-3">

                {{-- Search --}}
                <div class="col-md-6">
                    <label for="search" class="form-label">
                        Search Item
                    </label>

                    <input type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ old('search', request('search')) }}"
                        placeholder="Search by item name or code">
                </div>

                {{-- Transaction Type --}}
                <div class="col-md-6">
                    <label for="type" class="form-label">
                        Transaction Type
                    </label>

                    <select name="type" id="type" class="form-select">

                        <option value="">All Transactions</option>

                        <option value="in"
                            {{ old('type', request('type')) == 'in' ? 'selected' : '' }}>
                            Stock In
                        </option>

                        <option value="out"
                            {{ old('type', request('type')) == 'out' ? 'selected' : '' }}>
                            Stock Out
                        </option>

                    </select>
                </div>

                {{-- Start Date --}}
                <div class="col-md-6">
                    <label for="date_from" class="form-label">
                        Date From
                    </label>

                    <input type="date"
                        name="date_from"
                        id="date_from"
                        class="form-control @error('date_from') is-invalid @enderror"
                        value="{{ old('date_from', request('date_from')) }}">

                    @error('date_from')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- End Date --}}
                <div class="col-md-6">
                    <label for="date_to" class="form-label">
                        Date To
                    </label>

                    <input type="date"
                        name="date_to"
                        id="date_to"
                        class="form-control @error('date_to') is-invalid @enderror"
                        value="{{ old('date_to', request('date_to')) }}">

                    @error('date_to')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            {{-- Filter Buttons --}}
            <div class="d-flex gap-2 mt-4 history-filter-buttons">

                <button type="submit" class="btn btn-primary">
                    Apply Filters
                </button>

                <a href="{{ route('transaction-history.index') }}"
                    class="btn btn-secondary">
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- Transaction History Table --}}
    <div class="history-card">

        <div class="history-header d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-semibold mb-0">
                All Transactions
            </h5>

            <span class="history-muted">
                {{ $transactions->total() }} records found
            </span>

        </div>

        {{-- Horizontal Scroll Wrapper --}}
        <div class="history-table-wrapper">

            <table class="table history-table table-hover align-middle">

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

                                <h6 class="history-muted mb-2">
                                    No Transactions Found
                                </h6>

                                <p class="history-muted mb-0">
                                    No transactions match your search criteria.
                                </p>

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