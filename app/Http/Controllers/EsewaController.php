<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EsewaController extends Controller
{
    // Test credentials
    private $merchantCode = 'EPAYTEST';
    private $testUrl = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';

    public function initiatePayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'product_name' => 'required|string'
        ]);

        $amount = $request->amount;
        $productName = $request->product_name;
        
        // Generate a unique transaction ID
        $transactionId = uniqid();
        
        // Store transaction in session
        session([
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'product_name' => $productName
        ]);

        // Data for eSewa
        $data = [
            'amount' => $amount,
            'tax_amount' => 0,
            'total_amount' => $amount,
            'transaction_uuid' => $transactionId,
            'product_code' => 'EPAYTEST',
            'product_service_charge' => 0,
            'product_delivery_charge' => 0,
            'success_url' => route('esewa.success'),
            'failure_url' => route('esewa.failure'),
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
        ];

        // Generate signature
        $data['signature'] = $this->generateSignature($data);
$testUrl = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
        return view('payment-form', compact('data', 'testUrl'));
    }

    private function generateSignature($data)
    {
        $message = "total_amount={$data['total_amount']},transaction_uuid={$data['transaction_uuid']},product_code={$data['product_code']}";
        $secretKey = '8gBm/:&EnhH.1/q';
        
        return base64_encode(hash_hmac('sha256', $message, $secretKey, true));
    }

    public function success(Request $request)
    {
        $status = $request->query('status');
        
        if ($status === 'COMPLETE') {
            $transactionData = [
                'transaction_id' => session('transaction_id'),
                'amount' => session('amount'),
                'product_name' => session('product_name'),
                'status' => 'Success'
            ];
            
            // Clear session data
            session()->forget(['transaction_id', 'amount', 'product_name']);
            
            return view('payment-status', compact('transactionData'));
        }
        
        return redirect()->route('esewa.failure');
    }

    public function failure(Request $request)
    {
        $transactionData = [
            'transaction_id' => session('transaction_id'),
            'amount' => session('amount'),
            'product_name' => session('product_name'),
            'status' => 'Failed'
        ];
        
        // Clear session data
        session()->forget(['transaction_id', 'amount', 'product_name']);
        
        return view('payment-status', compact('transactionData'));
    }
}