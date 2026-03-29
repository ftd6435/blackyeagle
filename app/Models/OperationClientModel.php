<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationClientModel extends Model
{
    protected $table = 'operation_client_models';

    protected $fillable = [
        'reference',
        'client_id',
        'type_operation_id',
        'amount',
        'payment_method',
        'operation_date',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'operation_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'client_id');
    }

    public function typeOperation()
    {
        return $this->belongsTo(TypeOperationModel::class, 'type_operation_id');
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
