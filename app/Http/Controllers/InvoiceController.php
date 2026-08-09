<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function downloadAllInvoices()
    {
        $vehicles = Vehicle::all(); // Fetch all vehicles or filter as needed

        $pdf = Pdf::loadView('pdf.vehiclesInvoices', compact('vehicles')); // Using 'pdf.invoices' as a Blade view for rendering PDF

        return $pdf->download('vehiclesInvoices.pdf');
    }

    public function downloadInvoice($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        // Pass data to the PDF view
        $pdf = Pdf::loadView('pdf.singleVehicleInvoice', compact('vehicle'));

        // Download as PDF
        return $pdf->download("invoice_{$vehicle->id}.pdf");
    }
}
