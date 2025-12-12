<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Http\Request;

class MyTransactionsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Traer transacciones SOLO de cuentas del usuario
        $accountIds = Account::where('user_id', $userId)->pluck('id');

        $transactions = Transaction::whereIn('account_id', $accountIds)
            ->orderByDesc('posted_at')
            ->limit(500) // puedes cambiarlo, o paginar
            ->get();

        return view('my.transactions.index', compact('transactions'));
    }
}
