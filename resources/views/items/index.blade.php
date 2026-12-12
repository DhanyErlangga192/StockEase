@extends('layouts.app')

@section('title', 'Items')
@section('page-title', 'Item Management')

@section('content')

<style>
    .items-description {
        color: #94a3b8;
    }

    .items-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .items-card {
        background: #151f32;
        border: 1px solid #26344d;
        border-radius: 12px;
        padding: 25px;
    }

    .items-card .form-label {
        color: #ffffff;
    }

    .items-card .form-control,
    .items-card .form-select {
        border-radius: 8px;
    }

    .items-table {
        --bs-table-bg: transparent;
        --bs-table-color: #ffffff;
        --bs-table-border-color: #26344d;
        --bs-table-hover-bg: rgba(37, 99, 235, 0.08);
        --bs-table-hover-color: #ffffff;

        color: #ffffff;
        margin-bottom: 0;
    }

    .items-table th,
    .items-table td {
        white-space: nowrap;
        vertical-align: middle;
    }

    .items-table thead th {
        color: #ffffff;
    }

    .items-table tbody td {
        color: #ffffff;
    }

    .items-table tbody tr:hover td {
        background-color: rgba(37, 99, 235, 0.08);
    }

    .item-actions {
        display: flex;
        justify-content: center;
        gap: 6px;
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

    @media (max-width: 768px) {
        .items-header {
            align-items: stretch;
            flex-direction: column;
        }

        .items-header .btn {
            width: 100%;
        }

        .items-card {
            padding: 18px;
        }

        .item-actions {
            justify-content: flex-start;
        }

        .stockease-pagination {
            padding-bottom: 5px;
        }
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

    @media (max-width: 480px) {
        .items-card {
            padding: 15px;
        }

        .items-card-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .item-actions .btn {
            font-size: 12px;
            padding: 5px 9px;
        }
    }
</style>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="items-header mb-4">
        <div>
            <h4 class="fw-bold mb-1">Items</h4>
            <p class="items-description mb-0">
                Manage your inventory items and stock information.
            </p>
        </div>

        <a href="{{ route('items.create') }}" class="btn btn-primary">
            + Add Item
        </a>
    </div>

    {{-- Notifications --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Search and Filter --}}
    <div class="items-card mb-4">

        <form action="{{ route('items.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-5">
                    <label for="search" class="form-label fw-semibold">
                        Search Items
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search by item code or name..."
                    >
                </div>

                <div class="col-12 col-md-4">
                    <label for="category_id" class="form-label fw-semibold">
                        Filter by Category
                    </label>

                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">All Categories</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            Search
                        </button>

                        <a href="{{ route('items.index') }}"
                            class="btn btn-secondary flex-fill">
                            Reset
                        </a>
                    </div>
                </div>

            </div>

        </form>

    </div>

    {{-- Items Table --}}
    <div class="items-card">

        <div class="items-card-header d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0">Item List</h5>

            <span class="items-description" style="font-size: 13px;">
                {{ $items->total() }} items found
            </span>

        </div>

        <div class="table-responsive">

            <table class="table items-table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Unit</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($items as $item)

                        <tr>
                            <td>
                                {{ $items->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->item_code }}
                            </td>

                            <td>
                                {{ $item->name }}
                            </td>

                            <td>
                                {{ $item->category->name }}
                            </td>

                            <td>
                                @if ($item->stock <= 5)
                                    <span class="badge bg-danger">
                                        {{ number_format($item->stock) }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ number_format($item->stock) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->unit }}
                            </td>

                            <td>
                                <div class="item-actions">

                                    <a href="{{ route('items.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('items.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this item?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <h6 class="fw-bold">No Items Found</h6>

                                <p class="items-description mb-0">
                                    Start by adding your first inventory item.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="stockease-pagination d-flex justify-content-between align-items-center flex-wrap gap-3">
            {{ $items->links() }}
        </div>

    </div>

</div>

@endsection