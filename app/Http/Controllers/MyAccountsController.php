<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class MyAccountsController extends Controller
{
    public function index(Request $request)
    {
        $accounts = Account::where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return view('my.accounts.index', compact('accounts'));
    }

    public function show(Request $request, Account $account)
    {
        abort_unless($account->user_id === $request->user()->id, 403, 'No autorizado.');

        // Si quieres mostrar transacciones de esa cuenta:
        $transactions = method_exists($account, 'transactions')
            ? $account->transactions()->orderByDesc('posted_at')->limit(200)->get()
            : collect();

        return view('my.accounts.show', compact('account', 'transactions'));
    }
}
