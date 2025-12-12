<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts'; // misma tabla
    protected $fillable = [
        'user_id',
        'account_number',
        'account_type',
        'currency',
        'balance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction::class, 'account_id');
    }
}
