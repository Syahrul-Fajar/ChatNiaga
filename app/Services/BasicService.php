<?php

namespace App\Services;


use App\Models\Order;
use App\Models\Transaction;
use App\Traits\Notify;
use GPBMetadata\Google\Api\Auth;

class BasicService
{
    use Notify;

    public function setEnv($value)
    {
        $envPath = base_path('.env');
        $env = file($envPath);
        foreach ($env as $env_key => $env_value) {
            $entry = explode("=", $env_value, 2);
            $env[$env_key] = array_key_exists($entry[0], $value) ? $entry[0] . "=" . $value[$entry[0]] . "\n" : $env_value;
        }
        $fp = fopen($envPath, 'w');
        fwrite($fp, implode($env));
        fclose($fp);
    }

    public function preparePaymentUpgradation($deposit, $gateway_trx_id = null, $note = null)
    {
        try {
            $deposit->status = 1;
            $deposit->gateway_trx_id = $gateway_trx_id;
            $deposit->note = $note;
            $deposit->save();

            if ($deposit->depositable_type == Order::class) {
                $order = $deposit->depositable;
                $order->payment_status = 1;
                $order->save();

                $user = $deposit->user;
                $amount = $deposit->payable_amount_in_base_currency;
                $charge = $deposit->base_currency_charge;
                $trx_type = '+';
                $trx_id = $deposit->trx_id;
                $remarks = optional($deposit->gateway)->name;
                $transactional_id = $deposit->id;
                $transactional_type = $deposit->depositable_type;
                $this->makeTransaction($user, $amount, $charge, $trx_type, $trx_id, $remarks, $transactional_id, $transactional_type);
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function makeTransaction($user, $amount, $charge, $trx_type = null, $trx_id = null, $remarks = null, $transactional_id = null, $transactional_type = null)
    {
        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->amount = $amount;
        $transaction->charge = $charge;
        $transaction->trx_type = $trx_type;
        if ($trx_id != null) {
            $transaction->trx_id = $trx_id;
        }
        $transaction->remarks = $remarks;
        $transaction->transactional_id = $transactional_id;
        $transaction->transactional_type = $transactional_type;
        $transaction->save();
        return $transaction;
    }

    public function cryptoQR($wallet, $amount, $crypto = null)
    {
        $varb = $wallet . "?amount=" . $amount;
        return "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=$varb&choe=UTF-8";
    }
}
