<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'user_id',
        'subtotal',
        'tax',
        'grand_total',
        'status',
        'transaction_date',
        'pickup_date',
        'tax_rate',
        'payment_type',
        'payment_status',
        'order_status',
        'amount_paid',
        'overpayment_amount',
        'queue_number',
        'estimated_finish_time',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'pickup_date' => 'datetime',
        'estimated_finish_time' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->orderBy('payment_date', 'asc');
    }

    public function timelines()
    {
        return $this->hasMany(LaundryTimeline::class)->orderBy('created_at', 'asc');
    }

    public function isOverdue()
    {
        return $this->estimated_finish_time 
            && now()->gt($this->estimated_finish_time) 
            && !in_array($this->order_status, ['finished', 'picked_up', 'cancelled']);
    }

    public function isReadyForPickupWarning()
    {
        if ($this->order_status !== 'finished' || $this->pickup_date !== null) {
            return false;
        }
        $finishedTimeline = $this->timelines()->where('status', 'finished')->latest()->first();
        $finishedDate = $finishedTimeline ? $finishedTimeline->created_at : $this->updated_at;
        return now()->diffInDays($finishedDate) >= 3;
    }

    public function getRemainingBalanceAttribute()
    {
        return max(0, $this->grand_total - $this->amount_paid);
    }

    public function getInvoiceCodeAttribute()
    {
        $date = $this->transaction_date ? $this->transaction_date->format('Ymd') : now()->format('Ymd');
        return 'laundry-' . $date . '-' . sprintf('%05d', $this->id);
    }
}
