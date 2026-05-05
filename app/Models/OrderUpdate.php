<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderUpdate extends Model
{
    protected $fillable = [
        'transaction_id',
        'status',
        'catatan'
    ];

    public function transaction() { return $this->belongsTo(Transaction::class); }
}
