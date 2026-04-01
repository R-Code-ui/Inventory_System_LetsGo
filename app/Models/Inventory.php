<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'reorder_level',
        'location',
        'last_count_date',
    ];

    protected $casts = [
        'last_count_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor for stock status
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'out_of_stock';
        }
        if ($this->quantity <= $this->reorder_level) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    // Accessor for human-readable stock status
    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'Out of Stock',
            'low_stock' => 'Low Stock',
            default => 'In Stock',
        };
    }
}
