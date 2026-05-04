<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorController extends Controller
{
    
    public function getPo(Request $request)
    {
        $limit = $request->query('limit', 10);
        
        
        $pos = PurchaseOrder::where('vendor_id', $request->user()->id)
                            ->paginate($limit);

        $data = $pos->map(function ($po) {
            return [
                'no_po' => $po->no_po,
                'tanggal_po' => $po->tanggal_po,
                'kode_barang' => $po->kode_barang,
                'nama_barang' => $po->nama_barang,
                'qty' => $po->qty,
                'uom' => $po->uom,
                'status' => $po->status
            ];
        });

        
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'pagination' => [
                'page' => $pos->currentPage(),
                'limit' => (int) $pos->perPage(),
                'total' => $pos->total()
            ]
        ]);
    }

    
    public function storeBooking(Request $request)
    {
    
        $request->validate([
            'no_po' => 'required|string',
            'tanggal' => 'required|date|after_or_equal:today', // Tidak boleh tanggal lampau[cite: 1]
            'jam' => 'required|date_format:H:i',
            'qty_kirim' => 'required|integer|min:1',
            'no_kendaraan' => 'required|string',
            'driver' => 'required|string',
        ]);

        
        $po = PurchaseOrder::where('no_po', $request->no_po)
                           ->where('vendor_id', $request->user()->id)
                           ->first();

        if (!$po) {
            return response()->json(['status' => 'error', 'message' => 'PO tidak ditemukan atau bukan milik Anda'], 404);
        }

        
        $bookedQty = Booking::where('no_po', $po->no_po)->sum('qty_kirim');
        $sisaQty = $po->qty - $bookedQty;

        if ($request->qty_kirim > $sisaQty) {
            return response()->json(['status' => 'error', 'message' => 'Quantity kirim melebihi sisa quantity PO'], 400);
        }

        
        $isSlotTaken = Booking::where('tanggal', $request->tanggal)
                              ->where('jam', $request->jam)
                              ->exists();
                              
        if ($isSlotTaken) {
            return response()->json(['status' => 'error', 'message' => 'Slot waktu pengiriman sudah terisi, pilih jam/tanggal lain'], 400);
        }

        
        $id_booking = 'BOOK-' . strtoupper(Str::random(5));

        $booking = Booking::create([
            'id_booking' => $id_booking,
            'no_po' => $request->no_po,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'qty_kirim' => $request->qty_kirim,
            'no_kendaraan' => $request->no_kendaraan,
            'driver' => $request->driver,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Booking berhasil',
            'data' => [
                'id_booking' => $booking->id_booking,
                'no_po' => $booking->no_po,
                'tanggal' => $booking->tanggal,
                'jam' => $booking->jam
            ]
        ], 201);
    }
}