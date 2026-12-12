@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')

<style>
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

{{-- Page Description --}}
<div class="mb-4">
    <p class="text-secondary mb-0">
        Manage user accounts and review registration requests.
    </p>
</div>

{{-- Success Message --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- User Statistics --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Total Users</p>
                    <h3 class="mb-0">{{ $users->total() }}</h3>
                </div>

                <i class="bi bi-people fs-2 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Pending Approval</p>
                    <h3 class="mb-0">
                        {{ \App\Models\User::where('status', 'pending')->count() }}
                    </h3>
                </div>

                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Approved Users</p>
                    <h3 class="mb-0">
                        {{ \App\Models\User::where('status', 'approved')->count() }}
                    </h3>
                </div>

                <i class="bi bi-person-check fs-2 text-success"></i>
            </div>
        </div>
    </div>

</div>

{{-- User Table --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="mb-1">Registered Users</h5>
            <p class="text-secondary small mb-0">
                Review and manage registered accounts.
            </p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered At</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)

                    <tr>

                        <td>
                            {{ $users->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $user->name }}
                            </div>
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>
                            @if ($user->role === 'admin')
                                <span class="badge bg-primary">
                                    Admin
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Staff
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($user->status === 'pending')
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            @elseif ($user->status === 'approved')
                                <span class="badge bg-success">
                                    Approved
                                </span>
                            @elseif ($user->status === 'rejected')
                                <span class="badge bg-danger">
                                    Rejected
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Unknown
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                @if ($user->role !== 'admin' && $user->status === 'pending')

                                    {{-- Approve Button --}}
                                    <form action="{{ route('users.approve', $user->id) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Are you sure you want to approve this user?')">
                                            <i class="bi bi-check-lg"></i>
                                            Approve
                                        </button>
                                    </form>

                                    {{-- Reject Button --}}
                                    <form action="{{ route('users.reject', $user->id) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to reject this user?')">
                                            <i class="bi bi-x-lg"></i>
                                            Reject
                                        </button>
                                    </form>

                                @else

                                    <span class="text-secondary small">
                                        No actions
                                    </span>

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            No registered users found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="stockease-pagination d-flex justify-content-between align-items-center flex-wrap gap-3">
        {{ $users->links() }}
    </div>

</div>

@endsection