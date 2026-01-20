<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Gateway;
use App\Models\Payout;
use App\Models\PayoutMethod;
use App\Traits\ApiResponse;
use App\Traits\Notify;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stevebauman\Purify\Facades\Purify;

class PayoutController extends Controller
{
    use ApiResponse, Upload, Notify;
    public function payoutLog()
    {
        try {
            $payouts = Payout::where(['user_id' => Auth::id()])
                ->orderBy('id', 'desc')->paginate(basicControl()->paginate);
            if ($payouts->isEmpty()) {
                return response()->json($this->withError('Payout data not found'));
            }

            $formatedpayouts = $payouts->getCollection()->map(function ($item) {
                $status = [
                    0 => 'Pending',
                    1 => 'Generated',
                    2 => 'Success',
                    3 => 'Cancel',
                ][$item->status];

                return  [
                    'id' => $item->id,
                    'user_id' => $item->user_id,
                    'delivery_man_id' => $item->delivery_man_id,
                    'payout_method_id' => $item->payout_method_id,
                    'payout_currency_code' => $item->payout_currency_code,
                    'amount' => $item->amount,
                    'charge' => $item->charge,
                    'net_amount' => $item->net_amount,
                    'amount_in_base_currency' => currencyPosition($item->amount_in_base_currency),
                    'charge_in_base_currency' => currencyPosition($item->charge_in_base_currency),
                    'net_amount_in_base_currency' => currencyPosition($item->net_amount_in_base_currency),
                    'trx_id' => $item->trx_id,
                    'status' => $status,
                    'created_at' => dateTime($item->created_at),
                ];
            });
            $payouts->setCollection($formatedpayouts);
            return response()->json($this->withSuccess($payouts));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function payoutMethods()
    {
        try {
            $payoutMethods = PayoutMethod::where('is_active', 1)->get();
            if ($payoutMethods->isEmpty()) {
                return response()->json($this->withError('Payout methods not found'));
            }
            $formattedData = $payoutMethods->map(fn($item) => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'image' => getFile($item->driver, $item->logo),
                'currency' => basicControl()->base_currency,
                'currencySymbol' => basicControl()->currency_symbol,
                'description' => $item->description,
                'parameters' => $item->parameters,
                'supportedCurrency' => $item->supported_currency,
                'payoutCurrencies' => $item->payout_currencies,
                'currencies' => $item->currency_lists,
                'inputForm' => $item->inputForm,
                'bank_name' => $item->bank_name,
                'banks' => $item->banks,
                'isAutomatic' => $item->is_automatic,
            ]);
            $data['payoutMethods'] = $formattedData;
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function payoutSupportedCurrency(Request $request)
    {
        try {
            $gateway = PayoutMethod::where('id', $request->gateway)->first();
            if (!$gateway) {
                return response()->json($this->withError('Payout method not found'));
            }
            $data = [
                'supported_currency' => $gateway->supported_currency,
                'currencyType' => $gateway->currency_type,
            ];
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function checkAmount(Request $request)
    {
        try {
            $amount = $request->amount;
            $selectedCurrency = $request->selected_currency;
            $selectedPayoutMethod = $request->selected_payout_method;
            $data = $this->checkAmountValidate($amount, $selectedCurrency, $selectedPayoutMethod);
            return response()->json($this->withSuccess($data));
        }
        catch (\Exception $e ){
            return response()->json($this->withError('Invalid request'));
        }
    }

    public function getBankList(Request $request)
    {
        try {
            $currencyCode = $request->currencyCode;
            $methodObj = 'App\\Services\\Payout\\paystack\\Card';
            $data = $methodObj::getBank($currencyCode);
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function getBankForm(Request $request)
    {
        try {
            $bankName = $request->bankName;
            $bankArr = config('banks.' . $bankName);
            if ($bankArr['api'] != null) {
                $methodObj = 'App\\Services\\Payout\\flutterwave\\Card';
                $data = $methodObj::getBank($bankArr['api']);
                $value['bank'] = $data;
            }
            $value['input_form'] = $bankArr['input_form'];
            return response()->json($this->withSuccess($value));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function payoutRequest(Request $request)
    {
        try {
            $amount = $request->amount;
            $payoutMethod = $request->payout_method_id;
            $supportedCurrency = $request->supported_currency;

            $checkAmountValidateData = $this->checkAmountValidate($amount, $supportedCurrency, $payoutMethod);
            if (!$checkAmountValidateData['status']) {
                return response()->json($this->withError($checkAmountValidateData['message']));
            }

            $user = Auth::user();
            $payout = new Payout();
            $payout->user_id = $user->id;
            $payout->payout_method_id = $checkAmountValidateData['payout_method_id'];
            $payout->payout_currency_code = $checkAmountValidateData['currency'];
            $payout->amount = $checkAmountValidateData['amount'];
            $payout->charge = $checkAmountValidateData['payout_charge'];
            $payout->net_amount = $checkAmountValidateData['net_payout_amount'];
            $payout->amount_in_base_currency = $checkAmountValidateData['amount_in_base_currency'];
            $payout->charge_in_base_currency = $checkAmountValidateData['charge_in_base_currency'];
            $payout->net_amount_in_base_currency = $checkAmountValidateData['net_amount_in_base_currency'];
            $payout->information = null;
            $payout->feedback = null;
            $payout->status = 0;
            $payout->trx_id = strRandom();
            $payout->save();

            $data = [
                'trx_id' => $payout->trx_id,
                'message' => 'Payout Initiate Successfully',
            ];
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function confirmPayout(Request $request, $trx_id)
    {
        DB::beginTransaction();
        try {
            $base_currency = basicControl()->base_currency;
            $payout = Payout::where('trx_id', $trx_id)->first();
            if (!$payout){
                return response()->json($this->withError('Payout not found'));
            }
            $payoutMethod = PayoutMethod::find($payout->payout_method_id);
            if (!$payoutMethod){
                return response()->json($this->withError('Payout method not found'));
            }
            $returnData = compact('base_currency', 'payout', 'payoutMethod');

            if ($request->isMethod('get')) {
                if ($payoutMethod->code == 'flutterwave') {
                    DB::commit();
                    return response()->json($this->withSuccess($returnData));
                } elseif ($payoutMethod->code == 'paystack') {
                    DB::commit();
                    return response()->json($this->withSuccess($returnData));
                }
                DB::commit();
                return response()->json($this->withSuccess($returnData));

            } elseif ($request->isMethod('post')) {
                $params = $payoutMethod->inputForm;
                $rules = [];
                if ($params !== null) {
                    foreach ($params as $key => $cus) {
                        $rules[$key] = [$cus->validation == 'required' ? $cus->validation : 'nullable'];
                        if ($cus->type === 'file') {
                            $rules[$key][] = 'image';
                            $rules[$key][] = 'mimes:jpeg,jpg,png';
                            $rules[$key][] = 'max:4048';
                        } elseif ($cus->type === 'text') {
                            $rules[$key][] = 'max:191';
                        } elseif ($cus->type === 'number') {
                            $rules[$key][] = 'integer';
                        } elseif ($cus->type === 'textarea') {
                            $rules[$key][] = 'min:3';
                            $rules[$key][] = 'max:300';
                        }
                    }
                }

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($this->withError(collect($validator->errors())->collapse()));
                }

                $checkAmountValidate = $this->checkAmountValidate($payout->amount, $payout->payout_currency_code, $payout->payout_method_id);
                if (!$checkAmountValidate['status']) {
                    return response()->json($this->withError($checkAmountValidate['message']));
                }

                $params = $payoutMethod->inputForm;
                $reqField = [];
                foreach ($request->except('_token', '_method', 'type', 'currency_code', 'bank') as $k => $v) {
                    foreach ($params as $inKey => $inVal) {
                        if ($k == $inVal->field_name) {
                            if ($inVal->type == 'file' && $request->hasFile($inKey)) {
                                try {
                                    $file = $this->fileUpload($request[$inKey], config('filelocation.payoutLog.path'), null,null,'webp',60);
                                    $reqField[$inKey] = [
                                        'field_name' => $inVal->field_name,
                                        'field_value' => $file['path'],
                                        'field_driver' => $file['driver'],
                                        'validation' => $inVal->validation,
                                        'type' => $inVal->type,
                                    ];
                                } catch (\Exception $exp) {
                                    return response()->json($this->withError("Could not upload your {$inKey}"));
                                }
                            } else {
                                $reqField[$inKey] = [
                                    'field_name' => $inVal->field_name,
                                    'validation' => $inVal->validation,
                                    'field_value' => $v,
                                    'type' => $inVal->type,
                                ];
                            }
                        }
                    }
                }
                $payoutMethod = PayoutMethod::find($payout->payout_method_id);
                $payoutCurrencies = $payoutMethod->payout_currencies;

                if ($payoutMethod->is_automatic == 1) {
                    $currencyInfo = collect($payoutCurrencies)->where('name', $payout->payout_currency_code)->first();
                } else {
                    $currencyInfo = collect($payoutCurrencies)->where('currency_symbol', $payout->payout_currency_code)->first();
                }

                $reqField['amount'] = [
                    'field_name' => 'amount',
                    'field_value' => number_format($payout->amount, 2) .' '. $payout->payout_currency_code,
                    'type' => 'text',
                ];

                if ($payoutMethod->code == 'paypal') {
                    $reqField['recipient_type'] = [
                        'field_name' => 'receiver',
                        'validation' => $inVal->validation ?? null,
                        'field_value' => $request->recipient_type,
                        'type' => 'text',
                    ];
                }
                $payout->information = $reqField;
                $payout->status = 1;

                $user = Auth::user();
                $updateBalance = updateBalance($payout->user_id, $payout->net_amount_in_base_currency, 0);
                $this->userNotify($user, $payout);
                $payout->save();
                DB::commit();
                return response()->json($this->withSuccess('Payout generated successfully'));
            }
        }catch (\Exception $e){
            DB::rollback();
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function flutterwavePayout(Request $request, $trx_id)
    {
        try {
            $user = Auth::user();
            $payout = Payout::with('method')->where('trx_id', $trx_id)->first();
            if (!$payout){
                return response()->json($this->withError('Payout not found'));
            }
            $purifiedData = Purify::clean($request->all());
            if (empty($purifiedData['transfer_name'])) {
                return response()->json($this->withError("Transfer field is required"));
            }
            $validation = config('banks.' . $purifiedData['transfer_name'] . '.validation');
            $rules = [];
            if ($validation != null) {
                foreach ($validation as $key => $cus) {
                    $rules[$key] = 'required';
                }
            }
            if ($request->transfer_name == 'NGN BANK' || $request->transfer_name == 'NGN DOM' || $request->transfer_name == 'GHS BANK'
                || $request->transfer_name == 'KES BANK' || $request->transfer_name == 'ZAR BANK' || $request->transfer_name == 'ZAR BANK') {
                $rules['bank'] = 'required';
            }
            $rules['currency_code'] = 'required';
            $validate = Validator::make($request->all(), $rules);
            if ($validate->fails()) {
                return response()->json($this->withError(collect($validate->errors())->collapse()));
            }
            $checkAmountValidate = $this->checkAmountValidate($payout->amount, $payout->payout_currency_code, $payout->payout_method_id);
            if (!$checkAmountValidate['status']) {
                return response()->json($this->withError($checkAmountValidate['message']));
            }
            $collection = collect($purifiedData);
            $reqField = [];
            $metaField = [];
            if (config('banks.' . $purifiedData['transfer_name'] . '.input_form') != null) {
                foreach ($collection as $k => $v) {
                    foreach (config('banks.' . $purifiedData['transfer_name'] . '.input_form') as $inKey => $inVal) {
                        if ($k != $inKey) {
                            continue;
                        } else {
                            if ($inVal == 'meta') {
                                $metaField[$inKey] = $v;
                                $metaField[$inKey] = [
                                    'field_name' => $k,
                                    'field_value' => $v,
                                    'type' => 'text',
                                ];
                            } else {
                                $reqField[$inKey] = $v;
                                $reqField[$inKey] = [
                                    'field_name' => $k,
                                    'field_value' => $v,
                                    'type' => 'text',
                                ];
                            }
                        }
                    }
                }
                if ($request->transfer_name == 'NGN BANK' || $request->transfer_name == 'NGN DOM' || $request->transfer_name == 'GHS BANK'
                    || $request->transfer_name == 'KES BANK' || $request->transfer_name == 'ZAR BANK' || $request->transfer_name == 'ZAR BANK') {

                    $reqField['account_bank'] = [
                        'field_name' => 'Account Bank',
                        'field_value' => $request->bank,
                        'type' => 'text',
                    ];
                } elseif ($request->transfer_name == 'XAF/XOF MOMO') {
                    $reqField['account_bank'] = [
                        'field_name' => 'MTN',
                        'field_value' => 'MTN',
                        'type' => 'text',
                    ];
                } elseif ($request->transfer_name == 'FRANCOPGONE' || $request->transfer_name == 'mPesa' || $request->transfer_name == 'Rwanda Momo'
                    || $request->transfer_name == 'Uganda Momo' || $request->transfer_name == 'Zambia Momo') {
                    $reqField['account_bank'] = [
                        'field_name' => 'MPS',
                        'field_value' => 'MPS',
                        'type' => 'text',
                    ];
                }
                if ($request->transfer_name == 'Barter') {
                    $reqField['account_bank'] = [
                        'field_name' => 'barter',
                        'field_value' => 'barter',
                        'type' => 'text',
                    ];
                } elseif ($request->transfer_name == 'flutterwave') {
                    $reqField['account_bank'] = [
                        'field_name' => 'barter',
                        'field_value' => 'barter',
                        'type' => 'text',
                    ];
                }
                $payoutMethod = PayoutMethod::find($payout->payout_method_id);
                $payoutCurrencies = $payoutMethod->payout_currencies;
                $currencyInfo = collect($payoutCurrencies)->where('name', $request->currency_code)->first();
                $reqField['amount'] = [
                    'field_name' => 'amount',
                    'field_value' => number_format($payout->amount, 2) .' '. $request->currency_code,
                    'type' => 'text',
                ];
                $payout->information = $reqField;
                $payout->meta_field = $metaField;
            } else {
                $payout->information = null;
                $payout->meta_field = null;
            }
            $payout->status = 1;
            $payout->payout_currency_code = $request->currency_code;
            $payout->save();

            return response()->json($this->withSuccess('Payout generated successfully'));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function paystackPayout(Request $request, $trx_id)
    {
        try {
            $basicControl = basicControl();
            $payout = Payout::where('trx_id', $trx_id)->first();
            if (!$payout){
                return response()->json($this->withError('Payout not found'));
            }
            $payoutMethod = PayoutMethod::find($payout->payout_method_id);
            if (!$payoutMethod){
                return response()->json($this->withError('Payout method not found'));
            }
            if (empty($request->bank)) {
                return response()->json($this->withError('Bank field is required'));
            }
            $checkAmountValidate = $this->checkAmountValidate($payout->amount_in_base_currency, $payout->payout_currency_code, $payout->payout_method_id);
            if (!$checkAmountValidate['status']) {
                return response()->json($this->withError($checkAmountValidate['message']));
            }
            $rules = [];
            if ($payoutMethod->inputForm != null) {
                foreach ($payoutMethod->inputForm as $key => $cus) {
                    $rules[$key] = [$cus->validation == 'required' ? $cus->validation : 'nullable'];
                    if ($cus->type === 'file') {
                        $rules[$key][] = 'image';
                        $rules[$key][] = 'mimes:jpeg,jpg,png';
                        $rules[$key][] = 'max:2048';
                    } elseif ($cus->type === 'text') {
                        $rules[$key][] = 'max:191';
                    } elseif ($cus->type === 'number') {
                        $rules[$key][] = 'integer';
                    } elseif ($cus->type === 'textarea') {
                        $rules[$key][] = 'min:3';
                        $rules[$key][] = 'max:300';
                    }
                }
            }
            $validate = Validator::make($request->all(), $rules);
            if ($validate->fails()) {
                return response()->json($this->withError(collect($validate->errors())->collapse()));
            }
            $params = $payoutMethod->inputForm;
            $reqField = [];
            foreach ($request->except('_token', '_method', 'type', 'currency_code', 'bank') as $k => $v) {
                foreach ($params as $inKey => $inVal) {
                    if ($k == $inVal->field_name) {
                        if ($inVal->type == 'file' && $request->hasFile($inKey)) {
                            try {
                                $file = $this->fileUpload($request[$inKey], config('filelocation.payoutLog.path'),null,null,'webp',60);
                                $reqField[$inKey] = [
                                    'field_name' => $inVal->field_name,
                                    'field_value' => $file['path'],
                                    'field_driver' => $file['driver'],
                                    'validation' => $inVal->validation,
                                    'type' => $inVal->type,
                                ];
                            } catch (\Exception $exp) {
                                return response()->json($this->withError("Could not upload your {$inKey}"));
                            }
                        } else {
                            $reqField[$inKey] = [
                                'field_name' => $inVal->field_name,
                                'validation' => $inVal->validation,
                                'field_value' => $v,
                                'type' => $inVal->type,
                            ];
                        }
                    }
                }
            }
            $reqField['type'] = [
                'field_name' => "type",
                'field_value' => $request->type,
                'type' => 'text',
            ];
            $reqField['bank_code'] = [
                'field_name' => "bank_id",
                'field_value' => $request->bank,
                'type' => 'number',
            ];
            $payout->information = $reqField;
            $payout->status = 1;
            $payout->save();
            if (optional($payout->payoutMethod)->is_automatic == 1 && $basicControl->automatic_payout_permission) {
                $this->automaticPayout($payout);
                $redirectUrl = route('user.payout.index');
                return response()->json($this->withSuccess($redirectUrl));
            }
            return response()->json($this->withSuccess('Payout generated successfully'));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }



    public function checkAmountValidate($amount, $selectedCurrency, $selectedPayoutMethod)
    {
        $selectedPayoutMethod = PayoutMethod::where('id', $selectedPayoutMethod)->where('is_active', 1)->first();

        if (!$selectedPayoutMethod) {
            return response()->json($this->withError('Payment method not available for this transaction'));
        }

        $selectedCurrency = array_search($selectedCurrency, $selectedPayoutMethod->supported_currency);

        if ($selectedCurrency !== false) {
            $selectedPayCurrency = $selectedPayoutMethod->supported_currency[$selectedCurrency];
        } else {
            return response()->json($this->withError('Please choose the currency you\'d like to use for payment'));
        }

        if ($selectedPayoutMethod) {
            $payoutCurrencies = $selectedPayoutMethod->payout_currencies;
            if (is_array($payoutCurrencies)) {
                if ($selectedPayoutMethod->is_automatic == 1) {
                    $currencyInfo = collect($payoutCurrencies)->where('name', $selectedPayCurrency)->first();
                } else {
                    $currencyInfo = collect($payoutCurrencies)->where('currency_symbol', $selectedPayCurrency)->first();
                }
            } else {
                return null;
            }
        }

        $currencyType = $selectedPayoutMethod->currency_type;
        $limit = $currencyType == 0 ? 8 : 2;

        $status = false;
        $amount = getAmount($amount, $limit);

        if ($currencyInfo) {
            $percentage = getAmount($currencyInfo->percentage_charge, $limit);
            $percentage_charge = getAmount(($amount * $percentage) / 100, $limit);
            $fixed_charge = getAmount($currencyInfo->fixed_charge, $limit);
            $min_limit = getAmount($currencyInfo->min_limit, $limit);
            $max_limit = getAmount($currencyInfo->max_limit, $limit);
            $charge = getAmount($percentage_charge + $fixed_charge, $limit);
        }
        $payout_amount = getAmount($amount + $charge, $limit);
        $payout_amount_in_base_currency = getAmount($amount / $currencyInfo->conversion_rate ?? 1, $limit);
        $charge_in_base_currency = getAmount($charge / $currencyInfo->conversion_rate ?? 1, $limit);
        $net_amount_in_base_currency = $payout_amount_in_base_currency + $charge_in_base_currency;

        $user_balance = auth()->user()->balance;
        $user_balance_in_selected_currency = getAmount($user_balance * $currencyInfo->conversion_rate ?? 1, $limit);


        $basicControl = basicControl();
        if ($amount < $min_limit || $amount > $max_limit) {
            $message = "minimum payment $min_limit and maximum payment limit $max_limit";
        } elseif($payout_amount_in_base_currency > $user_balance) {
            $message = "Insufficient Balance! ".'You can Payout Only - '. $user_balance_in_selected_currency . ' '. $selectedPayCurrency;
        } else {
            $status = true;
            $message = "Amount : $amount" . " " . $selectedPayCurrency;
        }

        $data['status'] = $status;
        $data['message'] = $message;
        $data['payout_method_id'] = $selectedPayoutMethod->id;
        $data['fixed_charge'] = $fixed_charge;
        $data['percentage'] = $percentage;
        $data['percentage_charge'] = $percentage_charge;
        $data['min_limit'] = $min_limit;
        $data['max_limit'] = $max_limit;
        $data['charge'] = $charge;
        $data['amount'] = $amount;
        $data['payout_charge'] = $charge;
        $data['net_payout_amount'] = $payout_amount;
        $data['amount_in_base_currency'] = $payout_amount_in_base_currency;
        $data['charge_in_base_currency'] = $charge_in_base_currency;
        $data['net_amount_in_base_currency'] = $net_amount_in_base_currency;
        $data['conversion_rate'] = getAmount($currencyInfo->conversion_rate) ?? 1;
        $data['currency'] = $currencyInfo->name ?? $currencyInfo->currency_symbol;
        $data['base_currency'] = $basicControl->base_currency;
        $data['currency_limit'] = $limit;
        return $data;

    }

    public function userNotify($user, $payout)
    {
        $params = [
            'sender' => $user->name,
            'amount' => number_format($payout->amount , 2),
            'currency' => $payout->payout_currency_code,
            'transaction' => $payout->trx_id,
        ];

        $action = [
            "link" => route('admin.payout.log'),
            "icon" => "fa fa-money-bill-alt text-white",
            "name" => optional($payout->user)->firstname . ' ' . optional($payout->user)->lastname,
            "image" => getFile(optional($payout->user)->image_driver, optional($payout->user)->image),
        ];
        $firebaseAction = route('admin.payout.log');
        $this->adminMail('PAYOUT_REQUEST_TO_ADMIN', $params);
        $this->adminPushNotification('PAYOUT_REQUEST_TO_ADMIN', $params, $action);
        $this->adminFirebasePushNotification('PAYOUT_REQUEST_TO_ADMIN', $params, $firebaseAction);

        $params = [
            'amount' => number_format($payout->amount , 2),
            'currency' => $payout->payout_currency_code,
            'transaction' => $payout->trx_id,
        ];
        $action = [
            "link" => route('user.payout.index'),
            "icon" => "fa fa-money-bill-alt text-white"
        ];
        $firebaseAction = "#";
        $this->sendMailSms($user, 'PAYOUT_REQUEST_FROM', $params);
        $this->userPushNotification($user, 'PAYOUT_REQUEST_FROM', $params, $action);
        $this->userFirebasePushNotification($user, 'PAYOUT_REQUEST_FROM', $params, $firebaseAction);
    }

    public function automaticPayout($payout)
    {
        $methodObj = 'App\\Services\\Payout\\' . optional($payout->payoutMethod)->code . '\\Card';
        $data = $methodObj::payouts($payout);

        if (!$data) {
            return back()->with('alert', 'Method not available or unknown errors occur');
        }

        if ($data['status'] == 'error') {
            $payout->last_error = $data['data'];
            $payout->status = 3;
            $payout->save();
            return back()->with('error', $data['data']);
        }
    }


}
