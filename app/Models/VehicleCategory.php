<?php
// app/Models/VehicleCategory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public function pricings()
    {
        return $this->hasMany(Pricing::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }
}