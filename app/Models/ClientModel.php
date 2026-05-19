<?php

namespace App\Models;

use App\Models\Vente\BookingModel;
use App\Models\Vente\PaymentModel;
use App\Models\Vente\RefundModel;
use Illuminate\Database\Eloquent\Model;

class ClientModel extends Model
{
    protected $table = 'client_models';

    protected $fillable = [
        'code',
        'avatar',
        'parent_id',
        'first_name',
        'last_name',
        'email',
        'telephone',
        'date_of_birth',
        'address',
        'relative',
        'relative_telephone',
        'profession',
        'state',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope: Only active clients
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: Only inactive clients
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function parent()
    {
        return $this->belongsTo(ClientModel::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ClientModel::class, 'parent_id');
    }

    public function categories()
    {
        return $this->belongsToMany(CategoryModel::class, 'client_categories', 'client_id', 'category_id')
            ->withPivot('status', 'subcategory_id', 'created_by', 'updated_by')
            ->withTimestamps();
    }

    public function bookings()
    {
        return $this->hasMany(BookingModel::class, 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(PaymentModel::class, 'client_id');
    }

    public function refunds()
    {
        return $this->hasMany(RefundModel::class, 'client_id');
    }

    public function operations()
    {
        return $this->hasMany(OperationClientModel::class, 'client_id');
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
