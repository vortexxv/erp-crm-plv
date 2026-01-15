<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Supplier;
use App\Models\Invoice;
use App\Models\Purchase;
use Barryvdh\DomPDF\Facade\Pdf;

class DebtController extends Controller
{
    public function index()
    {
        // Clients who owe money (receivables)
        $receivables = Client::withSum('invoices as total_invoiced', 'total')
            ->withSum('invoices as total_paid', 'paid_amount')
            ->get()
            ->map(function ($client) {
                $client->balance = ($client->total_invoiced ?? 0) - ($client->total_paid ?? 0);
                return $client;
            })
            ->filter(fn($client) => $client->balance > 0)
            ->values();

        // Suppliers to pay (payables)
        $payables = Supplier::withSum('purchases as total_purchased', 'total')
            ->withSum('purchases as total_paid', 'paid_amount')
            ->get()
            ->map(function ($supplier) {
                $supplier->balance = ($supplier->total_purchased ?? 0) - ($supplier->total_paid ?? 0);
                return $supplier;
            })
            ->filter(fn($supplier) => $supplier->balance > 0)
            ->values();

        // Totals
        $totalReceivables = $receivables->sum('balance');
        $totalPayables = $payables->sum('balance');

        return inertia('Debts/Index', [
            'receivables' => $receivables,
            'payables' => $payables,
            'totalReceivables' => $totalReceivables,
            'totalPayables' => $totalPayables,
        ]);
    }

    public function clientHistory(Client $client)
    {
        $invoices = Invoice::where('client_id', $client->id)
            ->where('type', 'invoice')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalInvoiced = $invoices->sum('total');
        $totalPaid = $invoices->sum('paid_amount');
        $balance = $totalInvoiced - $totalPaid;

        return inertia('Debts/ClientHistory', [
            'client' => $client,
            'invoices' => $invoices,
            'totalInvoiced' => $totalInvoiced,
            'totalPaid' => $totalPaid,
            'balance' => $balance,
        ]);
    }

    public function supplierHistory(Supplier $supplier)
    {
        $purchases = Purchase::where('supplier_id', $supplier->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPurchased = $purchases->sum('total');
        $totalPaid = $purchases->sum('paid_amount');
        $balance = $totalPurchased - $totalPaid;

        return inertia('Debts/SupplierHistory', [
            'supplier' => $supplier,
            'purchases' => $purchases,
            'totalPurchased' => $totalPurchased,
            'totalPaid' => $totalPaid,
            'balance' => $balance,
        ]);
    }

    public function downloadClientStatement(Client $client)
    {
        $invoices = Invoice::where('client_id', $client->id)
            ->where('type', 'invoice')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalInvoiced = $invoices->sum('total');
        $totalPaid = $invoices->sum('paid_amount');
        $balance = $totalInvoiced - $totalPaid;

        $pdf = Pdf::loadView('pdf.client_statement', compact('client', 'invoices', 'totalInvoiced', 'totalPaid', 'balance'));
        return $pdf->download('Situation_Client_' . $client->company_name . '.pdf');
    }

    public function downloadSupplierStatement(Supplier $supplier)
    {
        $purchases = Purchase::where('supplier_id', $supplier->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPurchased = $purchases->sum('total');
        $totalPaid = $purchases->sum('paid_amount');
        $balance = $totalPurchased - $totalPaid;

        $pdf = Pdf::loadView('pdf.supplier_statement', compact('supplier', 'purchases', 'totalPurchased', 'totalPaid', 'balance'));
        return $pdf->download('Situation_Fournisseur_' . $supplier->company_name . '.pdf');
    }
}
