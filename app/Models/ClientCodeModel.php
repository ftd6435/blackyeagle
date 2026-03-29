<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientCodeModel extends Model
{
    protected $table = 'client_codes';

    protected $fillable = [
        'code',
        'generated_date',
        'assigned_to',
        'used_by_client',
        'is_used',
        'generated_by',
        'assigned_by',
        'assigned_at',
        'used_at',
    ];

    protected $casts = [
        'generated_date' => 'date',
        'is_used' => 'boolean',
        'assigned_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    // ── Scopes ──

    public function scopeAvailable($query)
    {
        return $query->where('is_used', false);
    }

    public function scopeUsed($query)
    {
        return $query->where('is_used', true);
    }

    public function scopeAssigned($query)
    {
        return $query->whereNotNull('assigned_to');
    }

    public function scopeUnassigned($query)
    {
        return $query->whereNull('assigned_to');
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('generated_date', $date);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeAvailableForUser($query, $userId)
    {
        return $query->where('assigned_to', $userId)->where('is_used', false);
    }

    // ── Relationships ──

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'used_by_client');
    }

    public function generatedByUser()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function assignedByUser()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
