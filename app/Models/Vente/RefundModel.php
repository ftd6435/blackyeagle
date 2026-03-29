<?php

namespace App\Models\Vente;

use App\Models\ClientModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class RefundModel extends Model
{
    protected $table = 'refund_models';

    protected $fillable = [
        'client_id',
        'booking_id',
        'payment_id',
        'amount_refunded',
        'refund_date',
        'refund_method',
        'reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount_refunded' => 'decimal:2',
        'refund_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'client_id');
    }

    public function booking()
    {
        return $this->belongsTo(BookingModel::class, 'booking_id');
    }

    public function payment()
    {
        return $this->belongsTo(PaymentModel::class, 'payment_id');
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
