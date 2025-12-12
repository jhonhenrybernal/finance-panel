<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;

class MyAccountController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        // Trae solo cuentas del usuario logueado
        $accounts = Account::where('user_id', $user->id)->get();

        return view('my.account.show', compact('user', 'accounts'));
    }
}
