<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Order;
use App\Models\ProductPurchaseInfo;
use App\Traits\ApiResponse;
use App\Traits\PaymentValidationCheck;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DepositController extends Controller
{
    use ApiResponse, Upload, PaymentValidationCheck;

    public function paymentLog()
    {
        try {
            $userId = Auth::id();
            $deposits = Deposit::with(['gateway:id,name,image,driver'])
                ->where('user_id',  $userId)
                ->orderBy('id', 'desc')
                ->paginate(basicControl()->paginate);
            if($deposits->isEmpty()) {
                return response()->json($this->withError('Deposits data not found'));
            }

            $formatedDeposits = $deposits->getCollection()->map(function ($item) {
                $status = [
                    0 => 'Pending',
                    1 => 'Successful',
                    2 => 'Requested',
                    3 => 'Rejected',
                ][$item->status];

                return  [
                    'id' => $item->id,
                    'user_id' => $item->user_id,
                    'payment_method_id' => $item->payment_method_id,
                    'payment_method_currency' => $item->payment_method_currency,
                    'amount' => $item->amount,
                    'payable_amount' => $item->payable_amount,
                    'payable_amount_in_base_currency' => currencyPosition($item->payable_amount_in_base_currency),
                    'trx_id' => $item->trx_id,
                    'status' => $status,
                    'created_at' => dateTime($item->created_at),
                    'gateway' => [
                        'id' => $item->gateway->id,
                        'name' => $item->gateway->name,
                        'image' => getFile($item->gateway->driver, $item->gateway->image),
                    ],
                ];
            });
            $deposits->setCollection($formatedDeposits);
            return response()->json($this->withSuccess($deposits));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function supportedCurrency(Request $request)
    {
        try {
            $gateway = Gateway::where('id', $request->gateway)->first();
            if (!$gateway){
                return response()->json($this->withError('Gateway not found'));
            }
            $data = [
                'supported_currency' => $gateway->supported_currency,
                'currencyType' => $gateway->currency_type,
                'rates' => $gateway->receivable_currencies,
            ];
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }

    }

    public function paymentRequest(Request $request)
    {
        DB::beginTransaction();
        try {
            $productPurchaseInfo = ProductPurchaseInfo::with('order')
                ->where('id', $request->product_purchase_info_id)
                ->first();
            if (!$productPurchaseInfo){
                return response()->json($this->withError('Product purchase info not found'));
            }

            if ($productPurchaseInfo->order == null || ($productPurchaseInfo->order->payment_type == 1 && $productPurchaseInfo->order->payment_status == 0)){
                if ($request->product_purchase_info_id) {
                    if ($request->payment_method == "cash_on_delivery") {
                        $order = Order::updateOrCreate(
                            ['product_purchase_info_id' => $request->product_purchase_info_id],
                            [
                                'user_id' => Auth::user()->id,
                                'gateway_id' => null,
                                'total_amount' => $request->amount,
                                'payment_type' => 0,
                            ]
                        );
                        $data = [
                            'message' => 'Order placed successfully',
                        ];
                        DB::commit();
                        return response()->json($this->withSuccess($data));
                    } else {
                        $order = Order::updateOrCreate(
                            ['product_purchase_info_id' => $request->product_purchase_info_id],
                            [
                                'user_id' => Auth::user()->id,
                                'gateway_id' => $request->gateway_id,
                                'total_amount' => $request->amount,
                                'payment_type' => 1,
                            ]
                        );
                    }
                }
                $amount = $request->cvt_amount;
                $gateway = $request->gateway_id;
                $currency = $request->supported_currency;
                $cryptoCurrency = $request->supported_crypto_currency;

                $checkAmountValidate = $this->validationCheck($amount, $gateway, $currency, $cryptoCurrency);
                if ($checkAmountValidate['status'] == 'error') {
                    DB::rollBack();
                    return response()->json($this->withError($checkAmountValidate['msg']));
                }

                $oldDeposit = Deposit::where('user_id', Auth::id())
                    ->where('depositable_id', $order->id)
                    ->first();

                if ($oldDeposit) {
                    $oldDeposit->payment_method_id = $checkAmountValidate['data']['gateway_id'];
                    $oldDeposit->payment_method_currency = $checkAmountValidate['data']['currency'];
                    $oldDeposit->amount = $amount;
                    $oldDeposit->percentage_charge = $checkAmountValidate['data']['percentage_charge'];
                    $oldDeposit->fixed_charge = $checkAmountValidate['data']['fixed_charge'];
                    $oldDeposit->payable_amount = $checkAmountValidate['data']['payable_amount'];
                    $oldDeposit->base_currency_charge = $checkAmountValidate['data']['base_currency_charge'];
                    $oldDeposit->payable_amount_in_base_currency = $checkAmountValidate['data']['payable_amount_base_in_currency'];
                    $oldDeposit->save();
                    DB::commit();
                    $trx_id = $oldDeposit->trx_id;
                    $redirectUrl = route('payment.process', $oldDeposit->trx_id);
                }else{
                    $deposit = Deposit::create([
                        'user_id' => Auth::id(),
                        'payment_method_id' => $checkAmountValidate['data']['gateway_id'],
                        'payment_method_currency' => $checkAmountValidate['data']['currency'],
                        'amount' => $amount,
                        'percentage_charge' => $checkAmountValidate['data']['percentage_charge'],
                        'fixed_charge' => $checkAmountValidate['data']['fixed_charge'],
                        'payable_amount' => $checkAmountValidate['data']['payable_amount'],
                        'base_currency_charge' => $checkAmountValidate['data']['base_currency_charge'],
                        'payable_amount_in_base_currency' => $checkAmountValidate['data']['payable_amount_base_in_currency'],
                        'trx_id' => strRandom(),
                        'status' => 0,
                        'depositable_id' => $order->id,
                        'depositable_type' => Order::class,
                    ]);
                    DB::commit();
                    $trx_id = $deposit->trx_id;
                    $redirectUrl = route('payment.process', $deposit->trx_id);
                }

                $data = [
                    'trx_id' => $trx_id,
                    'redirect_url' => $redirectUrl,
                ];
                return response()->json($this->withSuccess($data));
            }else{
                return response()->json($this->withError('Already done your Payment'));
            }
        }catch (\Exception $e){
            DB::rollBack();
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function checkConvertAmount(Request $request)
    {
        try {
            $rules = [
                'amount' => 'required',
                'selected_currency' => 'required',
                'select_gateway' => 'required'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $amount = $request->amount;
            $selectedCurrency = $request->selected_currency;
            $selectGateway = $request->select_gateway;
            $selectedCryptoCurrency = $request->selectedCryptoCurrency;
            $data = $this->checkConvertAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency);
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function checkConvertAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency = null)
    {
        $selectGateway = Gateway::where('id', $selectGateway)->where('status', 1)->first();
        if (!$selectGateway) {
            return response()->json($this->withError('Payment method not available for this transaction'));
        }

        if ($selectGateway->currency_type == 1) {
            $selectedCurrency = array_search($selectedCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return response()->json($this->withError('Please choose the currency you\'d like to use for payment'));
            }
        }

        if ($selectGateway->currency_type == 0) {
            $selectedCurrency = array_search($selectedCryptoCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return response()->json($this->withError('Please choose the currency you\'d like to use for payment'));
            }
        }

        if ($selectGateway) {
            $receivableCurrencies = $selectGateway->receivable_currencies;
            if (is_array($receivableCurrencies)) {
                if ($selectGateway->id < 999) {
                    $currencyInfo = collect($receivableCurrencies)->where('name', $selectedPayCurrency)->first();
                } else {
                    if ($selectGateway->currency_type == 1) {
                        $currencyInfo = collect($receivableCurrencies)->where('currency', $selectedPayCurrency)->first();
                    } else {
                        $currencyInfo = collect($receivableCurrencies)->where('currency', $selectedCryptoCurrency)->first();
                    }
                }
            } else {
                return null;
            }
        }

        $currencyType = $selectGateway->currency_type;
        $limit = $currencyType == 0 ? 8 : 2;
        $amount = getAmount($amount * $currencyInfo->conversion_rate, $limit);
        $status = false;

        if ($currencyInfo) {
            $percentage = getAmount($currencyInfo->percentage_charge, $limit);
            $percentage_charge = getAmount(($amount * $percentage) / 100, $limit);
            $fixed_charge = getAmount($currencyInfo->fixed_charge, $limit);
            $min_limit = getAmount($currencyInfo->min_limit, $limit);
            $max_limit = getAmount($currencyInfo->max_limit, $limit);
            $charge = getAmount($percentage_charge + $fixed_charge, $limit);
        }

        $basicControl = basicControl();
        $payable_amount = getAmount($amount + $charge, $limit);
        $amount_in_base_currency = getAmount($payable_amount / $currencyInfo->conversion_rate ?? 1, $limit);

        if ($amount < $min_limit || $amount > $max_limit) {
            $message = "minimum payment $min_limit and maximum payment limit $max_limit";
        } else {
            $status = true;
            $message = "Amount : $amount" . " " . $selectedPayCurrency;
        }

        $data['status'] = $status;
        $data['message'] = $message;
        $data['fixed_charge'] = $fixed_charge;
        $data['percentage'] = $percentage;
        $data['percentage_charge'] = $percentage_charge;
        $data['min_limit'] = $min_limit;
        $data['max_limit'] = $max_limit;
        $data['payable_amount'] = $payable_amount;
        $data['charge'] = $charge;
        $data['amount'] = $amount;
        $data['conversion_rate'] = $currencyInfo->conversion_rate ?? 1;
        $data['amount_in_base_currency'] = number_format($amount_in_base_currency, 2);
        $data['currency'] = ($selectGateway->currency_type == 1) ? ($currencyInfo->name ?? $currencyInfo->currency) : "USD";
        $data['base_currency'] = $basicControl->base_currency;
        $data['currency_limit'] = $limit;
        return $data;
    }








}
