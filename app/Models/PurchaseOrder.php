<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    //
    use HasFactory;
    protected $fillable = ['no_po', 'vendor_id', 'tanggal_po', 'kode_barang', 'nama_barang', 'qty', 'uom', 'status'];

    public function vendor() {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
