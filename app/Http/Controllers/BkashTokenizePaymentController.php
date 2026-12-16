<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Karim007\LaravelBkashTokenize\Facade\BkashPaymentTokenize;
use Karim007\LaravelBkashTokenize\Facade\BkashRefundTokenize;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class BkashTokenizePaymentController extends Controller
{
    public function index()
    {
        // 01619777282
        // 01770618575
        // 01929918378
        // 01877722345
        // 01770618576
        // 123456
        // 12121
        return view('bkashT::bkash-payment');
    }
    public function createPayment(Request $request)
    {

        $user = \Auth()->user();
        $inv = invoice_no_generate();
        $request['intent'] = 'sale';
        $request['mode'] = '0011'; //0011 for checkout
        $request['payerReference'] = $inv;
        $request['currency'] = 'BDT';
        $request['amount'] = $request->monthly_fees;
        $request['merchantInvoiceNumber'] = $inv;
        $request['callbackURL'] = config("bkash.callbackURL");


        $request_data_json = json_encode($request->all(), true);

        $response =  BkashPaymentTokenize::cPayment($request_data_json);

        if (isset($response['bkashURL'])) {

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->monthly_fees,
                'user_id' => $user->id,
                'payment_type' => 'monthly_payment',
            ], now()->addMinutes(5));

            return redirect()->away($response['bkashURL']);
        }
        else return redirect()->back()->with('error-alert2', $response['statusMessage']);
    }

    public function callBack(Request $request)
    {

        $paymentID = $request->paymentID; // From bKash
        $status = $request->transactionStatus;


        $cacheKey = 'bkash_payment_' . $paymentID;
        $cacheData = Cache::get($cacheKey);

        if ($request->status == 'success'){
            $response = BkashPaymentTokenize::executePayment($paymentID);


            //$response = BkashPaymentTokenize::executePayment($paymentID, 1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
            if (!$response){ //if executePayment payment not found call queryPayment
                $response = BkashPaymentTokenize::queryPayment($paymentID);

                //$response = BkashPaymentTokenize::queryPayment($request->paymentID,1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
            }

            if (isset($response['statusCode']) && $response['statusCode'] == "0000" && $response['transactionStatus'] == "Completed") {
                /*
                 * for refund need to store
                 * paymentID and trxID
                 * */

                 //info($cacheData);
                  if ($cacheData) {
                    // Create payment record now
                     $payment = Payment::create([
                            'bkash_payment_id' => $paymentID,
                            'invoice_no' => $cacheData['invoice_no'],
                            'paid_amount' => $cacheData['paid_amount'],
                            'user_id' => $cacheData['user_id'],
                            'payment_type' => $cacheData['payment_type'],
                            'payment_date' => Carbon::now()->toDateTimeString(),
                            'status' => 'completed'
                        ]);

                    // Clear session after use

                    Cache::forget($cacheKey);
                }

                $paymentSuccess = Payment::where('bkash_payment_id', $paymentID)->first();

                if($paymentSuccess && $paymentSuccess->payment_type == 'monthly_payment'){

                    User::where('id',$paymentSuccess->user_id)->update([
                        'current_payment_id'=>$paymentSuccess->id,
                        'monthly_payment_status'=>1,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString()
                    ]);
                }

                return BkashPaymentTokenize::success('Thank you for your payment', $response['trxID']);
            }

            if (isset($response['statusMessage'])) {
                return BkashPaymentTokenize::failure($response['statusMessage']);
            } else {
                return BkashPaymentTokenize::failure('Payment failed, but no error message was returned.');
            }

        }else if ($request->status == 'cancel'){
            // info($request->status);
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return BkashPaymentTokenize::cancel('Your payment is canceled');
        }else{
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return BkashPaymentTokenize::failure('Your transaction is failed');
        }
    }
}
