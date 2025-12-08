<?php
// app/Models/Address.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'phone', 'address_line1', 'address_line2',
        'city', 'state', 'country', 'pincode', 'landmark', 'type', 'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getFullAddressAttribute()
    {
        $address = $this->address_line1;
        if ($this->address_line2) {
            $address .= ', ' . $this->address_line2;
        }
        if ($this->landmark) {
            $address .= ', Near ' . $this->landmark;
        }
        $address .= ', ' . $this->city . ' - ' . $this->pincode;
        $address .= ', ' . $this->state . ', ' . $this->country;
        
        return $address;
    }

    public function getShortAddressAttribute()
    {
        $parts = explode(',', $this->address_line1);
        return $parts[0] . ', ' . $this->city . ' - ' . $this->pincode;
    }
}