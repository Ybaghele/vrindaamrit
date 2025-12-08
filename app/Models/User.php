<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'phone',
        'address',
        'farm_name',
        'farm_location',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function products()
    {
        // return $this->hasMany(Product::class);
        return $this->hasMany(Product::class, 'farmer_id');
    }

    // Scopes
    public function scopeCustomers($query)
    {
        return $query->where('user_type', 'customer');
    }

    public function scopeFarmers($query)
    {
        return $query->where('user_type', 'farmer');
    }

    // Check user type
    public function isCustomer()
    {
        return $this->user_type === 'customer';
    }

    public function isFarmer()
    {
        return $this->user_type === 'farmer';
    }
}