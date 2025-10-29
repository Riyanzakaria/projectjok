<?php
// app/Models/Pricing.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;
    
    // Izinkan mass assignment untuk kolom ini
    protected $fillable = [
        'vehicle_category_id',
        'service_type_id',
        'material_type_id',
        'price',
        'description',
    ];

    public function vehicleCategory()
    {
        return $this->belongsTo(VehicleCategory::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function materialType()
    {
        return $this->belongsTo(MaterialType::class);
    }
}
