<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &mdash; {{ config('app.name', 'VouchrFlow AI') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $activeCompany = $currentUser?->currentCompany;
        $navCompanies = $currentUser ? $currentUser->accessibleCompanies()->get() : collect();
    @endphp

    <div id="vfSidebarBackdrop" class="vf-sidebar-backdrop"></div>

    <!-- Sidebar -->
    <aside id="vfSidebar" class="vf-sidebar">
        <a href="{{ route('dashboard') }}" class="vf-brand">
            <span class="vf-brand-icon"><i class="bi bi-journal-check"></i></span>
            <span>VouchrFlow <span class="text-primary">AI</span></span>
        </a>

        <div class="overflow-auto flex-grow-1 pb-3">
            <div class="vf-nav-section">Workspace</div>
            <a href="{{ route('dashboard') }}" class="vf-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('companies.index') }}" class="vf-nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> Companies
            </a>

            <div class="vf-nav-section">Automation</div>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-file-earmark-arrow-up"></i> Bank Statements
                <span class="vf-phase-badge">P2</span>
            </a>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-arrow-left-right"></i> Transactions
                <span class="vf-phase-badge">P3</span>
            </a>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-book"></i> Ledgers
                <span class="vf-phase-badge">P2</span>
            </a>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-receipt-cutoff"></i> Vouchers
                <span class="vf-phase-badge">P4</span>
            </a>

            <div class="vf-nav-section">Compliance &amp; Reports</div>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-check2-circle"></i> Reconciliation
                <span class="vf-phase-badge">P5</span>
            </a>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-percent"></i> GST &amp; Invoices
                <span class="vf-phase-badge">P5</span>
            </a>
            <a href="#" class="vf-nav-link disabled" aria-disabled="true">
                <i class="bi bi-bar-chart-line"></i> Reports
                <span class="vf-phase-badge">P5</span>
            </a>

            <div class="vf-nav-section">Account</div>
            <a href="{{ route('profile.edit') }}" class="vf-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Profile &amp; Security
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="vf-main">
        <header class="vf-topbar">
            <div class="d-flex align-items-center gap-2">
                <button id="vfSidebarToggle" type="button" class="btn btn-sm btn-outline-secondary d-lg-none">
                    <i class="bi bi-list fs-5"></i>
                </button>

                @if ($navCompanies->isNotEmpty())
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-building text-primary"></i>
                            <span class="fw-semibold text-truncate" style="max-width: 190px;">
                                {{ $activeCompany?->name ?? 'Select Company' }}
                            </span>
                            @if ($activeCompany)
                                <span class="badge bg-primary-subtle text-primary d-none d-sm-inline">{{ $activeCompany->financial_year }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu shadow-sm border">
                            <li class="dropdown-header small">Switch Active Company</li>
                            @foreach ($navCompanies as $company)
                                <li>
                                    <form method="POST" action="{{ route('companies.switch', $company) }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between gap-3 {{ $activeCompany?->id === $company->id ? 'active' : '' }}">
                                            <span>{{ $company->name }}</span>
                                            <small class="opacity-75">{{ $company->financial_year }}</small>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-primary" href="{{ route('companies.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i> Create New Company
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center gap-2">
                <button id="vfThemeToggle" type="button" class="btn btn-sm btn-outline-secondary" title="Toggle theme">
                    <i class="bi bi-moon-stars"></i>
                </button>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <span class="badge rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">
                            {{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}
                        </span>
                        <span class="d-none d-md-inline fw-medium">{{ $currentUser->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                        <li class="px-3 py-2">
                            <div class="fw-semibold small">{{ $currentUser->name }}</div>
                            <div class="text-muted small">{{ $currentUser->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('companies.index') }}"><i class="bi bi-buildings me-2"></i>Companies</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="vf-content">
            @yield('content')
        </main>
    </div>

    <!-- Toast Notifications -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        @foreach (['success' => 'text-bg-success', 'error' => 'text-bg-danger', 'info' => 'text-bg-primary'] as $key => $style)
            @if (session($key))
                <div class="toast vf-toast align-items-center {{ $style }} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">{{ session($key) }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Global Confirmation Modal -->
    <div class="modal fade" id="vfConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Confirm Action</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-muted small" id="vfConfirmMessage">
                    Are you sure you want to proceed?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-sm btn-danger" id="vfConfirmSubmitBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
