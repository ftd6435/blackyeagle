<?php

namespace App\Models\Vente;

use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class BookingModel extends Model
{
    protected $table = 'booking_models';

    protected $fillable = [
        'client_id',
        'product_id',
        'booking_date',
        'quantity',
        'price',
        'total_amount',
        'payment_status',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'client_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }

    public function payments()
    {
        return $this->hasMany(PaymentModel::class, 'booking_id');
    }

    public function refunds()
    {
        return $this->hasMany(RefundModel::class, 'booking_id');
    }

    public function getTotalPaidAttribute(): float
    {
        $total = $this->relationLoaded('payments')
            ? $this->payments->sum('amount_paid')
            : $this->payments()->sum('amount_paid');

        return (float) $total;
    }

    public function getTotalRefundedAttribute(): float
    {
        $total = $this->relationLoaded('refunds')
            ? $this->refunds->sum('amount_refunded')
            : $this->refunds()->sum('amount_refunded');

        return (float) $total;
    }

    public function getNetPaidAttribute(): float
    {
        return max(0.0, $this->total_paid - $this->total_refunded);
    }

    public function getBalanceDueAttribute(): float
    {
        return max(0.0, (float) $this->total_amount - $this->net_paid);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
