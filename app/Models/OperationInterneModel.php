<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationInterneModel extends Model
{
    protected $table = 'operation_interne_models';

    protected $fillable = [
        'reference',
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
