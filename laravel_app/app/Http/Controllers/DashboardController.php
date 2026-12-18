<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $accessibleCompanies = $user->accessibleCompanies()->get();

        $selectedCompanyId = (int) $request->query('company_id', $user->current_company_id ?? 0);
        $activeCompany = $accessibleCompanies->firstWhere('id', $selectedCompanyId)
            ?? $accessibleCompanies->first();

        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $summary = [
            'total_transactions' => 0,
            'processed_transactions' => 0,
            'pending_transactions' => 0,
            'approved_vouchers' => 0,
            'rejected_transactions' => 0,
            'total_debit' => 0.00,
            'total_credit' => 0.00,
        ];

        $recentUploads = collect();
        $recentTransactions = collect();
        $recentApprovals = collect();

        $monthlyLabels = collect(range(5, 0))
            ->map(fn ($i) => now()->subMonths($i)->format('M Y'))
            ->values()
            ->all();
        $monthlyVolume = array_fill(0, 6, 0);
        $monthlyDebit = array_fill(0, 6, 0.0);
        $monthlyCredit = array_fill(0, 6, 0.0);
        $voucherDistribution = [];
        $processingSuccessRate = 0.0;

        if ($activeCompany && Schema::hasTable('bank_transactions')) {
            $txQuery = DB::table('bank_transactions')
                ->where('company_id', $activeCompany->id)
                ->whereBetween('transaction_date', [$startDate, $endDate]);

            $summary['total_transactions'] = (clone $txQuery)->count();
            $summary['processed_transactions'] = (clone $txQuery)->whereIn('status', ['processed', 'approved', 'exported'])->count();
            $summary['pending_transactions'] = (clone $txQuery)->whereIn('status', ['pending', 'needs_review'])->count();
            $summary['rejected_transactions'] = (clone $txQuery)->where('status', 'rejected')->count();
            $summary['total_debit'] = (float) (clone $txQuery)->sum('debit_amount');
            $summary['total_credit'] = (float) (clone $txQuery)->sum('credit_amount');

            if ($summary['total_transactions'] > 0) {
                $processingSuccessRate = round(
                    ($summary['processed_transactions'] / $summary['total_transactions']) * 100,
                    1
                );
            }

            $recentTransactions = DB::table('bank_transactions')
                ->where('company_id', $activeCompany->id)
                ->orderByDesc('transaction_date')
                ->limit(6)
                ->get();
        }

        if ($activeCompany && Schema::hasTable('uploaded_statements')) {
            $recentUploads = DB::table('uploaded_statements')
                ->where('company_id', $activeCompany->id)
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();
        }

        if ($activeCompany && Schema::hasTable('vouchers')) {
            $summary['approved_vouchers'] = DB::table('vouchers')
                ->where('company_id', $activeCompany->id)
                ->whereBetween('voucher_date', [$startDate, $endDate])
                ->whereIn('status', ['approved', 'exported'])
                ->count();

            $voucherDistribution = DB::table('vouchers')
                ->where('company_id', $activeCompany->id)
                ->select('voucher_type', DB::raw('COUNT(*) as total'))
                ->groupBy('voucher_type')
                ->pluck('total', 'voucher_type')
                ->toArray();

            $recentApprovals = DB::table('vouchers')
                ->where('company_id', $activeCompany->id)
                ->whereIn('status', ['approved', 'exported'])
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get();
        }

        $recentActivities = AuditLog::with(['user', 'company'])
            ->when($activeCompany, fn ($q) => $q->where('company_id', $activeCompany->id))
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('dashboard.index', [
            'accessibleCompanies' => $accessibleCompanies,
            'activeCompany' => $activeCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $summary,
            'recentUploads' => $recentUploads,
            'recentTransactions' => $recentTransactions,
            'recentApprovals' => $recentApprovals,
            'recentActivities' => $recentActivities,
            'charts' => [
                'labels' => $monthlyLabels,
                'volume' => $monthlyVolume,
                'debit' => $monthlyDebit,
                'credit' => $monthlyCredit,
                'voucherDistribution' => $voucherDistribution,
                'successRate' => $processingSuccessRate,
            ],
        ]);
    }
}
