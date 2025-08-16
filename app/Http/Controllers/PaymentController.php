<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Book;

class PaymentController extends Controller
{
    // Initiate payment, generate transaction UUID, prepare eSewa payload
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'amount'  => 'required|numeric',
            'book_id' => 'required|exists:books,id',
        ]);

        $amount = number_format((float) $request->input('amount'), 2, '.', '');
        $bookId = $request->input('book_id');
        $transactionUuid = (string) Str::uuid();
        $productCode = config('payment.esewa.product_code');
        $secretKey   = config('payment.esewa.secret_key');

        // Store transaction_uuid with the Book
        $book = Book::find($bookId);
        $book->transaction_uuid = $transactionUuid;
        $book->save();

        // Success and failure URLs WITHOUT query params to avoid query string issues
        $successUrl = url('/esewa/verify-payment');
        $failureUrl = url('/esewa/failed');

        // Create signature message string exactly as required by eSewa
        $message = "total_amount={$amount},transaction_uuid={$transactionUuid},product_code={$productCode}";

        $signature = base64_encode(hash_hmac('sha256', $message, $secretKey, true));

        Log::info("[eSewa] message: $message");
        Log::info("[eSewa] signature: $signature");

        $paymentData = [
            'amount'                   => $amount,
            'tax_amount'               => 0,
            'total_amount'             => $amount,
            'transaction_uuid'         => $transactionUuid,
            'product_code'             => $productCode,
            'product_service_charge'   => 0,
            'product_delivery_charge'  => 0,
            'success_url'              => $successUrl,
            'failure_url'              => $failureUrl,
            'signed_field_names'       => 'total_amount,transaction_uuid,product_code',
            'signature'                => $signature,
            'api_endpoint'             => config('payment.esewa.base_url') . '/api/epay/main/v2/form',
        ];

        return response()->json(['data' => $paymentData]);
    }


    // Handle callback from eSewa, verify payment status, update book
    public function verifyPayment(Request $request)
    {
        $dataEncoded = $request->query('data');

        Log::info('[eSewa] verifyPayment callback raw data:', $request->all());

        if (!$dataEncoded) {
            Log::error('[eSewa] Missing data parameter in callback.');
            return redirect()->route('esewa.failed')->with('error', 'Missing payment data.');
        }

        $decodedJson = base64_decode($dataEncoded);
        if ($decodedJson === false) {
            Log::error('[eSewa] Failed to decode base64 data.');
            return redirect()->route('esewa.failed')->with('error', 'Failed to decode payment data.');
        }

        $result = json_decode($decodedJson, true);
        if ($result === null || json_last_error() !== JSON_ERROR_NONE) {
            Log::error('[eSewa] JSON decode failed for payment data.', ['error' => json_last_error_msg()]);
            return redirect()->route('esewa.failed')->with('error', 'Invalid payment data.');
        }

        Log::info('[eSewa] Decoded payment result:', $result);

        if (empty($result['status']) || strtoupper($result['status']) !== 'COMPLETE') {
            Log::warning('[eSewa] Payment not complete.', ['status' => $result['status'] ?? null]);
            return redirect()->route('esewa.failed')->with('error', 'Payment not complete or failed.');
        }

        $transactionUuid = $result['transaction_uuid'] ?? null;
        if (!$transactionUuid) {
            Log::error('[eSewa] Missing transaction_uuid in payment data.');
            return redirect()->route('esewa.failed')->with('error', 'Missing transaction identifier.');
        }

        $book = Book::where('transaction_uuid', $transactionUuid)->first();
        if (!$book) {
            Log::error('[eSewa] Book not found for transaction_uuid: ' . $transactionUuid);
            return redirect()->route('esewa.failed')->with('error', 'Book record not found.');
        }

        // Update book status to indicate paid or activated
        $book->book_status = 1;
        $book->save();

        Log::info('[eSewa] Book status updated for book ID: ' . $book->id);

        return redirect()->route('esewa.success')->with('message', 'Payment successful, book activated.');
    }


    // Show success page view
    public function success()
    {
        $message = session('message', 'Payment successful!');
        return view('payment.success', compact('message'));
    }

    // Show failure page view
    public function failed()
    {
        $error = session('error', 'Payment failed. Please try again.');
        return view('payment.failed', compact('error'));
    }
}
