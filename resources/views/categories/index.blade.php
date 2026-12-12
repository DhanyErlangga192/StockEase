@extends('layouts.app')

@section('title', 'Categories')
@section('page-title', 'Category Management')

@section('content')

<style>
    .categories-description {
        color: #94a3b8;
    }

    .categories-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .categories-card {
        background: #151f32;
        border: 1px solid #26344d;
        border-radius: 12px;
        padding: 25px;
    }

    .categories-table {
        --bs-table-bg: transparent;
        --bs-table-color: #ffffff;
        --bs-table-border-color: #26344d;
        --bs-table-hover-bg: rgba(37, 99, 235, 0.08);
        --bs-table-hover-color: #ffffff;

        color: #ffffff;
        margin-bottom: 0;
    }

    .categories-table th,
    .categories-table td {
        white-space: nowrap;
        vertical-align: middle;
    }

    .categories-table thead th {
        color: #ffffff;
    }

    .categories-table tbody td {
        color: #ffffff;
    }

    .categories-table tbody tr:hover td {
        background-color: rgba(37, 99, 235, 0.08);
    }

    .category-actions {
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
        .categories-header {
            align-items: stretch;
            flex-direction: column;
        }

        .categories-header .btn {
            width: 100%;
        }

        .categories-card {
            padding: 18px;
        }

        .category-actions {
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
        .categories-card {
            padding: 15px;
        }

        .categories-card-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .category-actions .btn {
            font-size: 12px;
            padding: 5px 9px;
        }
    }
</style>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="categories-header mb-4">

        <div>
            <h4 class="fw-bold mb-1">Categories</h4>

            <p class="categories-description mb-0">
                Manage your inventory categories.
            </p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Add Category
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

    {{-- Categories Table --}}
    <div class="categories-card">

        <div class="categories-card-header d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0">Category List</h5>

            <span class="categories-description" style="font-size: 13px;">
                {{ $categories->total() }} categories found
            </span>

        </div>

        <div class="table-responsive">

            <table class="table categories-table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Total Items</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)

                        <tr>

                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $category->name }}
                            </td>

                            <td>
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $category->items_count }} items
                                </span>
                            </td>

                            <td>
                                <div class="category-actions">

                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('categories.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this category?')">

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

                            <td colspan="5" class="text-center py-5">

                                <h6 class="fw-bold">No Categories Found</h6>

                                <p class="categories-description mb-0">
                                    Start by adding your first inventory category.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="stockease-pagination d-flex justify-content-between align-items-center flex-wrap gap-3">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection