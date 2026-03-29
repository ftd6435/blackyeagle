<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcategoryModel extends Model
{
    protected $table = 'subcategories';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * Scope: Only active subcategories
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: Only inactive subcategories
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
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
