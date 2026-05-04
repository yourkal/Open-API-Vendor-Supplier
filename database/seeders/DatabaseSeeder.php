<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $vendor = User::create([
            'name' => 'PT Makmur Jaya (Vendor A)',
            'email' => 'vendor@rkm.co.id',
            'password' => Hash::make('password123'),
        ]);

        
        PurchaseOrder::create([
            'no_po' => 'PO123456',
            'vendor_id' => $vendor->id,
            'tanggal_po' => '2026-04-01',
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Minyak Goreng',
            'qty' => 100,
            'uom' => 'PCS',
            'status' => 'open'
        ]);
        
        PurchaseOrder::create([
            'no_po' => 'PO654321',
            'vendor_id' => $vendor->id,
            'tanggal_po' => '2026-04-05',
            'kode_barang' => 'BRG002',
            'nama_barang' => 'Beras 5Kg',
            'qty' => 50,
            'uom' => 'SAK',
            'status' => 'open'
        ]);
    }
}
