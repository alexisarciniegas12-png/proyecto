<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'invoice_date', 'amount', 'status'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
