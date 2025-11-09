<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'user_id','type','title','category','amount','date','note','attachment'
    ];
    public $timestamps = true;

    public function setTypeAttribute($value)
{
    $v = strtolower(trim($value));
    $map = [
        'pengeluaran' => 'expense',
        'keluar'      => 'expense',
        'expense'     => 'expense',
        'pemasukan'   => 'income',
        'masuk'       => 'income',
        'income'      => 'income',
    ];
    $this->attributes['type'] = $map[$v] ?? $v;
}

}


