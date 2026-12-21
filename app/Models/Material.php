<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'color',
        'price_per_dm2',
        'stock_dm2',
        'is_available',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'price_per_dm2' => 'decimal:2',
        'stock_dm2' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
