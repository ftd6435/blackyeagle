<?php

namespace App\Models\Vente;

use App\Models\ClientModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PaymentModel extends Model
{
    protected $table = 'payment_models';

    protected $fillable = [
        'client_id',
        'booking_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'is_old_payment',
        'paid_where',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'payment_date' => 'date',
        'is_old_payment' => 'boolean',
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

    public function refunds()
    {
        return $this->hasMany(RefundModel::class, 'payment_id');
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
