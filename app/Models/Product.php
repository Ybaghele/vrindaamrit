<?php
// app/Models/Product.php - ADD THESE METHODS
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'farmer_id', 'name', 'slug', 'description',
        'price', 'compare_price', 'unit', 'stock_quantity',
        'min_order_qty', 'max_order_qty', 'is_daily', 'is_weekly',
        'is_featured', 'is_active', 'image', 'gallery'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_daily' => 'boolean',
        'is_weekly' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'gallery' => 'array',
    ];

    // ADD THIS SCOPE METHOD
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ADD THIS FOR FEATURED PRODUCTS
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ADD THIS FOR DAILY PRODUCTS
    public function scopeDaily($query)
    {
        return $query->where('is_daily', true);
    }

    // ADD THIS FOR WEEKLY PRODUCTS
    public function scopeWeekly($query)
    {
        return $query->where('is_weekly', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Helpers
    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    public function getHasDiscountAttribute()
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->has_discount) return 0;
        
        return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/products/' . $this->image);
        }
        return asset('images/default-product.png');
    }

    // ADD THIS: Check if product is available
    public function getIsAvailableAttribute()
    {
        return $this->stock_quantity > 0 && $this->is_active;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Add this method for total quantity sold
    public function getTotalSoldAttribute()
    {
        return $this->orderItems()->sum('quantity');
    }

    // Add this method for total revenue
    public function getTotalRevenueAttribute()
    {
        return $this->orderItems()->sum('total');
    }
}