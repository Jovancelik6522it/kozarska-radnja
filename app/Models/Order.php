<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'material_id',
        'length_cm',
        'width_cm',
        'note',
        'consumption_dm2',
        'price',
        'status',
        'rejection_reason',
        'accepted_at',
        'started_at',
        'finished_at',
        'picked_up_at',
        'rejected_at',
        'cancelled_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'product_id' => 'integer',
        'material_id' => 'integer',
        'length_cm' => 'decimal:2',
        'width_cm' => 'decimal:2',
        'consumption_dm2' => 'decimal:2',
        'price' => 'decimal:2',
        'accepted_at' => 'timestamp',
        'started_at' => 'timestamp',
        'finished_at' => 'timestamp',
        'picked_up_at' => 'timestamp',
        'rejected_at' => 'timestamp',
        'cancelled_at' => 'timestamp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
