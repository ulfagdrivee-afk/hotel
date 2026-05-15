<?php

namespace App\Http\Controllers;
use App\Models\Reservasi;
use App\Models\Kamar;
// use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with('tamu','kamar')->get();
        $data = $reservasi->map(function($reservasi) {
            return [
                'id' => $reservasi->id,
                'tamu_id' => $reservasi->tamu_id,
                'kamar_id' => $reservasi->kamar_id,
                'tanggal_checkin' => $reservasi->tanggal_checkin,
                'tanggal_checkout' => $reservasi->tanggal_checkout,
                'status_pemesanan' => $reservasi->status_pemesanan,
                'created_at' => $reservasi->created_at,
                'updated_at' => $reservasi->updated_at,
            ];
        });

        return response()->json([
            'message' => 'Get all reservasi successful',
            'data' => [
                'reservasi' => $data
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tamu_id' => 'required|exists:tamus,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date',
            'status_pemesanan' => 'required|in:confirmed,pending,cancelled',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        
        //  $reservasi = Reservasi::create([
        
        // ]);
        
        // $kamar = Kamar::with('tipe')->find($request->harga_per_malam);
        // $harga = $kamar->tipe->harga_per_malam;
        // $checkin = Carbon::parse($request->tanggal_checkin);
        // $checkout = Carbon::parse($request->tanggal_checkout);
        // $lama = $checkin->diffinDays($checkout);
        // $subtotal = $harga * $lama;
        // $pajak = $harga * 0.05;
        // $total = $subtotal + $pajak;   

    
        $reservasi = Reservasi::create([
        // 'reservasi_id' => $request->reservasi_id,
            'tamu_id' => $request->tamu_id,
            'kamar_id' => $request->kamar_id,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'status_pemesanan' => $request->status_pemesanan,
        // 'tanggal_bayar' => now(),
        // 'total_biaya' => $total,
        // 'metode_pembayaran' => $request->metode_pembayaran,
        ]);
        

        return response()->json([
            'message' => 'Create reservasi successful',
            'data' => $reservasi,
            // 'data' => $pembayaran
        ], 201);



     

        // return response()->json([
        //     'message' => 'Pembayaran',
        //     'data' => $pembayaran
        // ], 201);

       
    }

    public function destroy($id)
    {
        Reservasi::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'delete reservasi successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

      $validator = Validator::make($request->all(), [
         'tamu_id' => 'required|exists:tamus,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date',
            'status_pemesanan' => 'required|in:confirmed,pending,cancelled',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $kamar->update([
            'tamu_id' => $request->tamu_id,
            'kamar_id' => $request->kamar_id,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'status_pemesanan' => $request->status_pemesanan,

        ]);

        return response()->json([
            'message' => 'Update reservasi Successful',
            'data' => $reservasi
        ], 200);
    }
}
