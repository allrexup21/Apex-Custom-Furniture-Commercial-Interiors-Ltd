<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];

    protected $casts = ['due_date' => 'date'];

    public function order() { return $this->belongsTo(Order::class); }

    public function payments() { return $this->hasMany(Payment::class); }

    public function onlinePayments() { return $this->hasMany(OnlinePayment::class)->latest(); }

    public function scopeUnpaid($q)
    {
        return $q->whereRaw('amount > coalesce((select sum(amount) from payments where payments.invoice_id = invoices.id), 0)');
    }

    public function getPaidAttribute() { return $this->payments->sum('amount'); }

    public function getBalanceAttribute() { return round($this->amount - $this->paid, 2); }

    public function getStatusAttribute()
    {
        return $this->balance <= 0 ? 'Paid' : ($this->paid > 0 ? 'Partial' : 'Unpaid');
    }
}
