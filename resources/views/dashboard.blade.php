@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<style>
    /* Summary Cards */
    .stat-card {
        transition: transform 0.25s ease, border-color 0.25s ease;
        min-width: 0;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: #3b82f6;
    }

    .stat-label {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #ffffff;
        overflow-wrap: anywhere;
    }

    .stat-description {
        color: #64748b;
        font-size: 12px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
    }

    .icon-purple {
        background: rgba(168, 85, 247, 0.15);
        color: #c084fc;
    }

    .icon-green {
        background: rgba(34, 197, 94, 0.15);
        color: #4ade80;
    }

    .icon-orange {
        background: rgba(249, 115, 22, 0.15);
        color: #fb923c;
    }

    .stat-alert,
    .stat-success {
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid #26344d;
        font-size: 12px;
    }

    .stat-alert {
        color: #fb923c;
    }

    .stat-success {
        color: #4ade80;
    }

    /* Dashboard Sections */
    .dashboard-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #ffffff;
    }

    .dashboard-muted {
        color: #94a3b8;
        font-size: 12px;
    }

    /* Stock Chart */
    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }

    /* Dashboard Tables */
    .dashboard-table {
        --bs-table-bg: transparent;
        --bs-table-color: #e2e8f0;
        --bs-table-border-color: #26344d;
        --bs-table-hover-bg: rgba(37, 99, 235, 0.08);
        --bs-table-hover-color: #ffffff;

        margin-bottom: 0;
    }

    .dashboard-table th {
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .dashboard-table td {
        color: #e2e8f0;
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-view-all {
        font-size: 12px;
        font-weight: 600;
        border-radius: 7px;
        white-space: nowrap;
    }

    .dashboard-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-value {
            font-size: 28px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            font-size: 20px;
        }

        .chart-container {
            height: 260px;
        }

        .dashboard-section-header {
            align-items: flex-start;
        }
    }

    @media (max-width: 480px) {
        .stat-value {
            font-size: 26px;
        }

        .stat-label {
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-description {
            font-size: 11px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            font-size: 18px;
        }

        .stat-alert,
        .stat-success {
            font-size: 11px;
        }

        .chart-container {
            height: 230px;
        }

        .dashboard-section-title {
            font-size: 16px;
        }

        .dashboard-section-header {
            flex-wrap: wrap;
        }

        .dashboard-card {
            padding: 18px;
        }

        .dashboard-welcome h4 {
            font-size: 21px;
        }
    }
</style>

{{-- Welcome Section --}}
<div class="dashboard-welcome mb-4">
    <h4 class="fw-bold">
        Welcome back, {{ Auth::user()->name }}!
    </h4>

    <p style="color: #94a3b8;" class="mb-0">
        Here's an overview of your inventory today.
    </p>
</div>

{{-- Statistics Cards --}}
<div class="row g-3 g-lg-4 mb-4">

    {{-- Total Items --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card stat-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <p class="stat-label">Total Items</p>
                    <h2 class="stat-value">{{ number_format($totalItems) }}</h2>
                    <small class="stat-description">Registered items</small>
                </div>

                <div class="stat-icon icon-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Categories --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card stat-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <p class="stat-label">Total Categories</p>
                    <h2 class="stat-value">{{ number_format($totalCategories) }}</h2>
                    <small class="stat-description">Available categories</small>
                </div>

                <div class="stat-icon icon-purple">
                    <i class="bi bi-grid"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Stock --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card stat-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <p class="stat-label">Total Stock</p>
                    <h2 class="stat-value">{{ number_format($totalStock) }}</h2>
                    <small class="stat-description">Units in inventory</small>
                </div>

                <div class="stat-icon icon-green">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock Items --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card stat-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <p class="stat-label">Low Stock Items</p>
                    <h2 class="stat-value">{{ number_format($lowStockItems) }}</h2>
                    <small class="stat-description">Items with stock ≤ 5</small>
                </div>

                <div class="stat-icon icon-orange">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>

            @if ($lowStockItems > 0)
                <div class="stat-alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Attention required
                </div>
            @else
                <div class="stat-success">
                    <i class="bi bi-check-circle-fill"></i>
                    Stock levels are healthy
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Stock Movement Chart --}}
<div class="content-card dashboard-card mb-4">

    <div class="dashboard-section-header">
        <div>
            <h5 class="dashboard-section-title mb-1">Stock Movement</h5>

            <small class="dashboard-muted">
                Stock In and Stock Out during the last 7 days
            </small>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="stockMovementChart"></canvas>
    </div>

</div>

{{-- Low Stock and Recent Transactions --}}
<div class="row g-4 mb-4">

    {{-- Low Stock Alert --}}
    <div class="col-12 col-xl-5">
        <div class="content-card dashboard-card h-100">

            <div class="dashboard-section-header">
                <h5 class="dashboard-section-title mb-0">
                    Low Stock Alert
                </h5>

                <span class="badge bg-warning text-dark">
                    {{ $lowStockItems }} Items
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle dashboard-table">

                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Stock</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lowStockItemList as $item)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $item->name }}
                                </td>

                                <td>
                                    {{ $item->category->name ?? 'Uncategorized' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ number_format($item->stock) }} {{ $item->unit }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4"
                                    style="color: #94a3b8;">
                                    All items have sufficient stock.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="col-12 col-xl-7">
        <div class="content-card dashboard-card h-100">

            <div class="dashboard-section-header">
                <h5 class="dashboard-section-title mb-0">
                    Recent Transactions
                </h5>

                <a href="{{ route('transaction-history.index') }}"
                    class="btn btn-sm btn-outline-primary dashboard-view-all">
                    View All
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle dashboard-table">

                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $transaction->item->name ?? 'Deleted Item' }}
                                </td>

                                <td>
                                    @if ($transaction->type === 'in')
                                        <span class="badge bg-success">Stock In</span>
                                    @else
                                        <span class="badge bg-danger">Stock Out</span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format($transaction->quantity) }}
                                </td>

                                <td>
                                    {{ $transaction->created_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4"
                                    style="color: #94a3b8;">
                                    No transactions available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartLabels = @json($chartLabels);
    const stockInData = @json($stockInData);
    const stockOutData = @json($stockOutData);

    const chartCanvas = document.getElementById('stockMovementChart');

    if (chartCanvas) {
        new Chart(chartCanvas, {
            type: 'bar',

            data: {
                labels: chartLabels,

                datasets: [
                    {
                        label: 'Stock In',
                        data: stockInData,
                        backgroundColor: '#16a34a',
                        borderRadius: 6,
                        maxBarThickness: 35
                    },
                    {
                        label: 'Stock Out',
                        data: stockOutData,
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                        maxBarThickness: 35
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1',
                            usePointStyle: true,
                            padding: 20
                        }
                    },

                    tooltip: {
                        backgroundColor: '#111c30',
                        titleColor: '#ffffff',
                        bodyColor: '#cbd5e1',
                        borderColor: '#26344d',
                        borderWidth: 1,
                        padding: 12
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.08)'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94a3b8',
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.12)'
                        }
                    }
                }
            }
        });
    }
</script>

@endpush