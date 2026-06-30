<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('seller');

        $dateFrom = $request->input('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->input('date_to', now()->endOfMonth()->format('Y-m-d'));

        $query->whereBetween('created_at', [
            \Carbon\Carbon::parse($dateFrom)->startOfDay(),
            \Carbon\Carbon::parse($dateTo)->endOfDay()
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(15);

        // Stats calculation
        $monthlyPayments = Payment::whereBetween('created_at', [
            \Carbon\Carbon::parse($dateFrom)->startOfDay(),
            \Carbon\Carbon::parse($dateTo)->endOfDay()
        ])->get();
        
        $totalRevenue = $monthlyPayments->where('status', 'paid')->sum('amount');
        $totalBills = $monthlyPayments->sum('amount');
        $activeBills = $monthlyPayments->whereIn('status', ['unpaid', 'overdue'])->count();
        
        // Previous period calculation for growth
        $daysDiff = \Carbon\Carbon::parse($dateFrom)->diffInDays(\Carbon\Carbon::parse($dateTo));
        $lastPeriodStart = \Carbon\Carbon::parse($dateFrom)->subDays($daysDiff + 1)->startOfDay();
        $lastPeriodEnd = \Carbon\Carbon::parse($dateFrom)->subDay()->endOfDay();
        
        $lastMonthRevenue = Payment::whereBetween('created_at', [$lastPeriodStart, $lastPeriodEnd])
            ->where('status', 'paid')
            ->sum('amount');
            
        $revenueGrowth = $lastMonthRevenue > 0 ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : ($totalRevenue > 0 ? 100 : 0);

        $paidPayments = $monthlyPayments->where('status', 'paid');
        $paymentRate = $totalBills > 0 ? round(($totalRevenue / $totalBills) * 100, 1) : 100;
        
        $avgPaymentDays = 0;
        if ($paidPayments->count() > 0) {
            $totalDays = $paidPayments->reduce(function ($carry, $payment) {
                return $carry + $payment->created_at->diffInDays($payment->paid_at ?? $payment->updated_at);
            }, 0);
            $avgPaymentDays = round($totalDays / $paidPayments->count(), 1);
        }

        $stats = [
            'total_revenue' => $totalRevenue,
            'revenue_growth' => $revenueGrowth,
            'total_bills' => $totalBills,
            'active_bills' => $activeBills,
            'payment_rate' => $paymentRate,
            'avg_payment_days' => $avgPaymentDays,
        ];

        return view('pages.admin.payments.index', compact('payments', 'stats'));
    }
    
    public function approve(Payment $payment)
    {
        if ($payment->status->value === 'paid') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi.');
        }

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function export(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->input('date_to', now()->endOfMonth()->format('Y-m-d'));

        $payments = Payment::with('seller')
            ->whereBetween('created_at', [
                \Carbon\Carbon::parse($dateFrom)->startOfDay(),
                \Carbon\Carbon::parse($dateTo)->endOfDay()
            ])
            ->get();

        $filename = "laporan_keuangan_{$dateFrom}_sampai_{$dateTo}.csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID Tagihan', 'Seller', 'Jumlah Tagihan (Rp)', 'Status', 'Tanggal Dibuat', 'Tanggal Lunas'];

        $callback = function() use($payments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id, 
                    $payment->seller->name, 
                    $payment->amount, 
                    $payment->status->value, 
                    $payment->created_at->format('Y-m-d'), 
                    $payment->paid_at ? $payment->paid_at->format('Y-m-d') : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
