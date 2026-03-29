<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    protected $table = 'category_models';

    protected $fillable = [
        'name',
        'level',
        'description',
        'status',
        'created_by',
        'updated_by'
    ];

    /**
     * Scope: Only active categories
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: Only inactive categories
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function clients()
    {
        return $this->belongsToMany(ClientModel::class, 'client_categories', 'category_id', 'client_id')
            ->withPivot('status', 'created_by', 'updated_by')
            ->withTimestamps();
    }

    public function subcategories()
    {
        return $this->hasMany(SubcategoryModel::class, 'category_id');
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
