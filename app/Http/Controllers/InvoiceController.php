<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function pdf(Bill $bill)
    {
        $bill->load(['customer', 'meter', 'payments.receiver']);
        
        $pdf = Pdf::loadView('bills.pdf', compact('bill'));
        
        return $pdf->download('invoice-BILL-' . str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function print(Bill $bill)
    {
        $bill->load(['customer', 'meter', 'payments.receiver']);
        return view('bills.print', compact('bill'));
    }
}
