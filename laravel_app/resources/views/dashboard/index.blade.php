@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Accounting Automation Dashboard</h4>
            <p class="text-muted small mb-0">
                @if ($activeCompany)
                    Viewing <strong>{{ $activeCompany->name }}</strong> (FY {{ $activeCompany->financial_year }})
                @else
                    No active company selected
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <select name="company_id" class="form-select form-select-sm" style="width: auto;">
                @foreach ($accessibleCompanies as $c)
                    <option value="{{ $c->id }}" {{ $activeCompany?->id === $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" style="width: auto;">
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" style="width: auto;">
            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        @php
            $currency = $activeCompany?->currency ?? 'INR';
            $symbol = $currency === 'INR' ? '₹' : $currency.' ';
        @endphp

        <div class="col-6 col-md-4 col-xl-3">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Total Transactions</span>
                    <span class="vf-stat-icon bg-primary-subtle text-primary"><i class="bi bi-arrow-left-right"></i></span>
                </div>
                <div class="vf-stat-value">{{ number_format($summary['total_transactions']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Processed</span>
                    <span class="vf-stat-icon bg-info-subtle text-info"><i class="bi bi-cpu"></i></span>
                </div>
                <div class="vf-stat-value">{{ number_format($summary['processed_transactions']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Pending Review</span>
                    <span class="vf-stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="vf-stat-value">{{ number_format($summary['pending_transactions']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Approved Vouchers</span>
                    <span class="vf-stat-icon bg-success-subtle text-success"><i class="bi bi-patch-check"></i></span>
                </div>
                <div class="vf-stat-value">{{ number_format($summary['approved_vouchers']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Rejected Transactions</span>
                    <span class="vf-stat-icon bg-danger-subtle text-danger"><i class="bi bi-x-circle"></i></span>
                </div>
                <div class="vf-stat-value">{{ number_format($summary['rejected_transactions']) }}</div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Total Debit</span>
                    <span class="vf-stat-icon bg-danger-subtle text-danger"><i class="bi bi-arrow-up-right"></i></span>
                </div>
                <div class="vf-stat-value">{{ $symbol }}{{ number_format($summary['total_debit'], 2) }}</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="vf-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="vf-stat-label">Total Credit</span>
                    <span class="vf-stat-icon bg-success-subtle text-success"><i class="bi bi-arrow-down-left"></i></span>
                </div>
                <div class="vf-stat-value">{{ $symbol }}{{ number_format($summary['total_credit'], 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Monthly Transaction Volume</h6>
                <div style="height: 240px;"><canvas id="vfVolumeChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Debit vs Credit</h6>
                <div style="height: 240px;"><canvas id="vfDebitCreditChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Voucher Distribution</h6>
                <div style="height: 240px;"><canvas id="vfVoucherDistChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Processing Success Rate</h6>
                <div style="height: 240px;" class="d-flex align-items-center justify-content-center">
                    <canvas id="vfSuccessRateChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Recent Transactions &amp; Uploads</h6>
                @if ($recentTransactions->isEmpty() && $recentUploads->isEmpty())
                    <div class="vf-empty-state py-4">
                        <div class="vf-empty-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <h6 class="fw-bold text-body mb-1">Ready for Bank Statement Ingestion</h6>
                        <p class="small mb-0">
                            Phase 1 foundation is live. Statement uploads, PDF/OCR extraction, and AI ledger prediction will populate this feed in Phases 2 &amp; 3.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentTransactions as $tx)
                                    <tr>
                                        <td class="small">{{ $tx->transaction_date }}</td>
                                        <td class="small">{{ Str::limit($tx->description, 50) }}</td>
                                        <td class="small text-end fw-semibold">
                                            {{ $tx->debit_amount > 0 ? '-'.$symbol.number_format($tx->debit_amount, 2) : '+'.$symbol.number_format($tx->credit_amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Recent User Activity</h6>
                @if ($recentActivities->isEmpty())
                    <p class="small text-muted mb-0">No activity recorded for this company yet.</p>
                @else
                    <ul class="list-group list-group-flush small">
                        @foreach ($recentActivities as $log)
                            <li class="list-group-item px-0 bg-transparent d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="fw-semibold">{{ $log->user?->name ?? 'System' }}</span>
                                    <div class="text-muted"><code>{{ $log->action }}</code></div>
                                </div>
                                <span class="text-muted text-nowrap">{{ $log->created_at?->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const chartData = @json($charts);
    const primary = '#2563eb';
    const emerald = '#10b981';
    const rose = '#ef4444';
    const amber = '#f59e0b';
    const violet = '#8b5cf6';

    new Chart(document.getElementById('vfVolumeChart'), {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Transactions',
                data: chartData.volume,
                borderColor: primary,
                backgroundColor: 'rgba(37, 99, 235, 0.12)',
                fill: true,
                tension: 0.35,
            }],
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
    });

    new Chart(document.getElementById('vfDebitCreditChart'), {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [
                { label: 'Debit', data: chartData.debit, backgroundColor: rose, borderRadius: 6 },
                { label: 'Credit', data: chartData.credit, backgroundColor: emerald, borderRadius: 6 },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false },
    });

    const vLabels = Object.keys(chartData.voucherDistribution);
    const vValues = Object.values(chartData.voucherDistribution);
    new Chart(document.getElementById('vfVoucherDistChart'), {
        type: 'doughnut',
        data: {
            labels: vLabels.length ? vLabels : ['No Vouchers Yet'],
            datasets: [{
                data: vValues.length ? vValues : [1],
                backgroundColor: vLabels.length ? [primary, emerald, amber, violet, rose] : ['#e2e8f0'],
            }],
        },
        options: { responsive: true, maintainAspectRatio: false },
    });

    const rate = Number(chartData.successRate || 0);
    new Chart(document.getElementById('vfSuccessRateChart'), {
        type: 'doughnut',
        data: {
            labels: ['Processed', 'Remaining'],
            datasets: [{
                data: [rate, Math.max(0, 100 - rate)],
                backgroundColor: [emerald, '#e2e8f0'],
                borderWidth: 0,
            }],
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%' },
    });
</script>
@endpush
