<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = ['id_booking', 'no_po', 'tanggal', 'jam', 'qty_kirim', 'no_kendaraan', 'driver'];
}