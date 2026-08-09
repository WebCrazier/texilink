<?php

namespace App\Http\Controllers;

use App\Models\AssociationFee;
use App\Models\FeeType;
use App\Models\Association;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


class AssociationFeeController extends Controller
{
    public function index()
    {
        $associationFees = AssociationFee::with(['association', 'feeType'])->get();
        $associations = Association::all();
        $feeTypes = FeeType::all();
        return view('association_fee.index', compact('associationFees', 'associations', 'feeTypes'));
    }

    public function store(Request $request)
    {
        AssociationFee::create($request->all());
        return redirect()->back()->with('success', 'Association Fee created successfully!');
    }

    public function update(Request $request, $id)
    {
        $associationFee = AssociationFee::findOrFail($id);
        $associationFee->update($request->all());
        return redirect()->back()->with('success', 'Association Fee updated successfully!');
    }

    public function delete($id)
    {
        $associationFee = AssociationFee::findOrFail($id);
        $associationFee->delete();
        return redirect()->back()->with('success', 'Association Fee deleted successfully!');
    }

    public function pay(Request $request, $id)
    {
        $associationFee = AssociationFee::findOrFail($id);

        // Update payment status and set paid_at timestamp
        $associationFee->update([
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method, // Store the selected payment method
            'paid_at' => now(), // Set the current timestamp
        ]);

        return redirect()->back()->with('success', 'Payment successful!');
    }

    public function generateReport($associationId)
    {
        $associationFees = AssociationFee::with(['association', 'feeType'])
            ->where('association_id', $associationId)
            ->get();

        $pdf = Pdf::loadView('association_fee.report', compact('associationFees'));
        return $pdf->download('association_fee_report.pdf');
    }
}
