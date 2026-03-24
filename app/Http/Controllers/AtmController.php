<?php
namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class AtmController extends Controller
{
    public function createToken()
    {
        return csrf_field();
    }

    // 新規口座を開設する
    public function accountOpen()
    {
        $account = new BankAccount();
        $account->deposit_balance = 0;
        $account->save();

        return $account;
    }
    // 特定口座の残高を返却する
    public function balanceReference($accountId)
    {
        $account = BankAccount::find($accountId);

        return response()->json(["deposit_balance" => $account->deposit_balance]);
    }
    public function deposit($accountId, Request $request)
    {
        $account = BankAccount::find($accountId);
        $account->deposit_balance += $request->amount;
        $account->save();

        return response()->json(["deposit_balance" => $account->deposit_balance]);
    }
    // 預金から減算し残高を返却する
    public function withdrawal($accountId, Request $request)
    {
        $account = BankAccount::find($accountId);
        $amount = $request->amount;

        if ($account->deposit_balance >= $amount) {
            $account->deposit_balance -= $amount;
            $account->save();
        }

        return response()->json(["deposit_balance" => $account->deposit_balance]);
    }
}