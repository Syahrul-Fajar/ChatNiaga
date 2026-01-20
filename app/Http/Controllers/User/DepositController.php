<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Fund;
use App\Models\Gateway;
use App\Models\Order;
use App\Models\ProductPurchaseInfo;
use App\Services\FacebookPixelService;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use App\Traits\PaymentValidationCheck;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{

    use PaymentValidationCheck;

    public function supportedCurrency(Request $request)
    {
        $gateway = Gateway::where('id', $request->gateway)->first();
        return response([
            'success' => true,
            'data' => $gateway->supported_currency,
            'currencyType' => $gateway->currency_type,
        ]);
    }

    public function checkAmount(Request $request)
    {
        if ($request->ajax()) {
            $amount = $request->amount;
            $selectedCurrency = $request->selected_currency;
            $selectGateway = $request->select_gateway;
            $selectedCryptoCurrency = $request->selectedCryptoCurrency;
            $data = $this->checkAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency);
            return response()->json($data);
        }
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function checkAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency = null)
    {
        $selectGateway = Gateway::where('id', $selectGateway)->where('status', 1)->first();
        if (!$selectGateway) {
            return ['status' => false, 'message' => "Payment method not available for this transaction"];
        }

        if ($selectGateway->currency_type == 1) {
            $selectedCurrency = array_search($selectedCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return ['status' => false, 'message' => "Please choose the currency you'd like to use for payment"];
            }
        }

        if ($selectGateway->currency_type == 0) {
            $selectedCurrency = array_search($selectedCryptoCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return ['status' => false, 'message' => "Please choose the currency you'd like to use for payment"];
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
        $amount = getAmount($amount, $limit);
        $payable_amount = getAmount($amount * $currencyInfo->conversion_rate ?? 1, $limit);
        $status = false;

        if ($currencyInfo) {
            $percentage = getAmount($currencyInfo->percentage_charge, $limit);
            $percentage_charge = getAmount(($payable_amount * $percentage) / 100, $limit);
            $fixed_charge = getAmount($currencyInfo->fixed_charge, $limit);
            $min_limit = getAmount($currencyInfo->min_limit, $limit);
            $max_limit = getAmount($currencyInfo->max_limit, $limit);
            $charge = getAmount($percentage_charge + $fixed_charge, $limit);
        }

        $basicControl = basicControl();
        $payable_amount = getAmount($payable_amount + $charge, $limit);
        $amount_in_base_currency = getAmount($amount, $limit);

        if ($payable_amount < $min_limit || $payable_amount > $max_limit) {
            $message = "minimum payment $min_limit and maximum payment limit $max_limit";
        } else {
            $status = true;
            $message = "Amount : $payable_amount" . " " . $selectedPayCurrency;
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

    public function paymentRequest(Request $request)
    {
        DB::beginTransaction();
        try {
            $productPurchaseInfo = ProductPurchaseInfo::with('order')
                ->where('id', $request->product_purchase_info_id)
                ->first();

            if ($productPurchaseInfo->order == null || ($productPurchaseInfo->order->payment_type == 1 && $productPurchaseInfo->order->payment_status == 0)){
                if ($request->product_purchase_info_id) {
                    if ($request->payment_method == "cash_on_delivery") {
                        $order = Order::updateOrCreate(
                            ['product_purchase_info_id' => $request->product_purchase_info_id],
                            [
                                'user_id' => Auth::user()->id ?? null,
                                'gateway_id' => null,
                                'total_amount' => $request->amount,
                                'payment_type' => 0,
                            ]
                        );
                        DB::commit();
                        return redirect()->route('order.confirmation', $request->product_purchase_info_id)->with('success', 'Order Done Successfully');
                    } else {
                        $order = Order::updateOrCreate(
                            ['product_purchase_info_id' => $request->product_purchase_info_id],
                            [
                                'user_id' => Auth::user()->id ?? null,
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
                    return back()->with('error', $checkAmountValidate['msg']);
                }

                if ($productPurchaseInfo->order != null && ($productPurchaseInfo->order->payment_type == 1 && $productPurchaseInfo->order->payment_status == 0)){
                    $deposit = Deposit::where('user_id', Auth::id())->where('depositable_id', $order->id)->first();
                    $deposit->update([
                        'user_id' => Auth::user()->id ?? null,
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
                }else{
                    $deposit = Deposit::create([
                        'user_id' => Auth::user()->id ?? null,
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
                }
                DB::commit();
                return redirect(route('payment.process', $deposit->trx_id));
            }else{
                return redirect()->route('products')->with('warning', 'Already done your Payment');
            }
        }catch (\Exception $e){
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function checkConvertAmount(Request $request)
    {
        if ($request->ajax()) {
            $amount = $request->amount;
            $selectedCurrency = $request->selected_currency;
            $selectGateway = $request->select_gateway;
            $selectedCryptoCurrency = $request->selectedCryptoCurrency;
            $data = $this->checkConvertAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency);
            return response()->json($data);
        }
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function checkConvertAmountValidate($amount, $selectedCurrency, $selectGateway, $selectedCryptoCurrency = null)
    {
        $selectGateway = Gateway::where('id', $selectGateway)->where('status', 1)->first();
        if (!$selectGateway) {
            return ['status' => false, 'message' => "Payment method not available for this transaction"];
        }

        if ($selectGateway->currency_type == 1) {
            $selectedCurrency = array_search($selectedCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return ['status' => false, 'message' => "Please choose the currency you'd like to use for payment"];
            }
        }

        if ($selectGateway->currency_type == 0) {
            $selectedCurrency = array_search($selectedCryptoCurrency, $selectGateway->supported_currency);
            if ($selectedCurrency !== false) {
                $selectedPayCurrency = $selectGateway->supported_currency[$selectedCurrency];
            } else {
                return ['status' => false, 'message' => "Please choose the currency you'd like to use for payment"];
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
