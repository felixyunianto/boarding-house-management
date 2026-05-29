<?php

namespace App\Http\Controllers\TenantOwner;

use App\Exports\FinancialReportExport;
use App\Http\Controllers\Controller;
use App\Services\TenantOwner\ReportService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService)
    {
        $revenueRange = (int) ($request->revenue_range ?? 6);
        $expenseRange = (int) ($request->expense_range ?? 6);

        if (! in_array($revenueRange, [6, 12])) {
            $revenueRange = 6;
        }

        if (! in_array($expenseRange, [6, 12])) {
            $expenseRange = 6;
        }

        $summary = $reportService->getSummary(
            month: now()->month,
            year: now()->year
        );

        $revenueChart = $reportService->getRevenueChart($revenueRange);
        $expenseChart = $reportService->getExpenseChart($expenseRange);

        $recentTransactions = $reportService->getRecentTransactions();

        return view('tenant_owner.reports.index', compact(
            'summary',
            'revenueChart',
            'expenseChart',
            'recentTransactions',
            'revenueRange',
            'expenseRange'
        ));
    }

    public function exportPdf(ReportService $reportService)
    {
        $data = $reportService->getFinancialReport();

        $pdf = Pdf::loadView('pdf.financial-report', $data);

        return $pdf->download(
            'financial-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    public function exportExcel()
    {
        return Excel::download(
            new FinancialReportExport(),
            'financial-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
