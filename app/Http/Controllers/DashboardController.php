<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return inertia('Dashboard', [
            'stats' => [
                'total_clients' => \App\Models\Client::count(),
                'pending_quotations' => \App\Models\Quotation::where('status', 'draft')->count(),
                'active_orders' => \App\Models\SalesOrder::where('status', 'production')->count(),
                'pending_invoices' => \App\Models\Invoice::where('status', '!=', 'paid')->sum('total') - \App\Models\Invoice::where('status', '!=', 'paid')->sum('paid_amount'),
                'monthly_revenue' => \App\Models\Invoice::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total'),
            ],
            'recent_orders' => \App\Models\SalesOrder::with('client')->latest()->take(5)->get(),
        ]);
    }
}
