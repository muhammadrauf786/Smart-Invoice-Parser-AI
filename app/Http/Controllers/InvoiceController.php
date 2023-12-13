<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VisionParser;
use App\Models\Expense;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())->latest()->get();
        return view('invoices.index', compact('expenses'));
    }

    public function store(Request $request, VisionParser $parser)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,jpg|max:10240' // Allow up to 10MB upload
        ]);

        try {
            $file = $request->file('receipt');
            $path = $file->store('receipts');
            $fullPath = storage_path('app/' . $path);

            // 1. Compress Image
            $compressedPath = $parser->compressImage($fullPath);

            // 2. Parse Image
            $data = $parser->parseReceipt($compressedPath);

            // 3. Save to DB
            $expense = Expense::create([
                'user_id' => Auth::id() ?? 1,
                'vendor' => $data['vendor'] ?? 'Unknown',
                'date' => $data['date'] ?? date('Y-m-d'),
                'total' => $data['total'] ?? 0.00,
                'line_items' => $data['items'] ?? [],
                'receipt_path' => $path
            ]);

            // Clean up compressed temp file
            @unlink($compressedPath);

            return back()->with('success', "Parsed successfully! Vendor: {$expense->vendor}, Total: {$expense->total}");
            
        } catch (\Exception $e) {
            return back()->withError('Failed to parse invoice: ' . $e->getMessage());
        }
    }
}
