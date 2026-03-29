<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeOperationModel extends Model
{
    protected $table = 'type_operation_models';

    protected $fillable = [
        'name', // e.g: "Encaissement", "Décaissement", etc.
        'nature', // 1 = Entrée, 0 = Sortie
        'description',
        'status', // true = active, false = inactive
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'nature' => 'integer',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope: Only active types of operations
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: Only inactive types of operations
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function operationsClient()
    {
        return $this->hasMany(OperationClientModel::class, 'type_operation_id');
    }

    public function operationsInterne()
    {
        return $this->hasMany(OperationInterneModel::class, 'type_operation_id');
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
