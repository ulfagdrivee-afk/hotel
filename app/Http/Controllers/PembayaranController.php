<?php

namespace App\Http\Controllers;
use App\Models\Pembayaran;
use App\Models\Reservasi;
// use App\Models\Kamar;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;
class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('reservasi')->get();

        $data = $pembayaran->map(function($pembayaran) {
            return [
                'id' => $pembayaran->id,
                'reservasi_id' => $pembayaran->reservasi_id,
                'tanggal_bayar' => $pembayaran->tanggal_bayar,
                'total_biaya' => $pembayaran->total_biaya,
                'metode_pembayaran' => $pembayaran->metode_pembayaran,
                'created_at' => $pembayaran->created_at,
                'updated_at' => $pembayaran->updated_at,
            ];
        });

        return response()->json([
            'message' => 'Get all pembayaran successful',
            'data' => [
                'pembayaran' => $data
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservasi_id' => 'required|exists:reservasis,id',
            // 'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required|in:tunai,transfer',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }


        //   $kamar = Kamar::with('kamar.tipe')->find($request->kamar_id);
        // $reservasi = 1000000;
        // $reservasi = Reservasi::with('tipe')->find($request->1000000);
        // $harga = $reservasi->tipe->harga_per_malam;
        // $harga = 
       //$checkin = Carbon::parse($request->tanggal_checkin)->startOfDay();
       //$checkout = Carbon::parse($request->tanggal_checkout)->startOfDay();

      // $checkin=12;
// $lama = 1+1;
// $toDate = Carbon::parse($request->tanggal_checkout)->format('d-m-Y');
// $fromDate = Carbon::parse($request->tanggal_checkin)->format('d-m-y');
// return $toDate->diffInDays($fromDate);


// dd($lama);
    // $reservasi = Reservasi::with('tipe')
    //         ->find($request->reservasi_id);
           $reservasi = Reservasi::with('kamar.tipe')
            ->find($request->reservasi_id);
        // $reservasi = Reservasi::find(2);
$checkin = Carbon::parse($reservasi->tanggal_checkin);
$checkout = Carbon::parse($reservasi->tanggal_checkout);

$lama = $checkin->diffInDays($checkout);
$harga = $reservasi->kamar->tipe->harga_per_malam;
    $subtotal = $harga * $lama;
        $pajak = $harga * 0.05;
        $total = $subtotal  + $pajak;

        $pembayaran = Pembayaran::create([
        'reservasi_id' => $request->reservasi_id,
        
        'tanggal_bayar' => now(),
        'total_biaya' => $total,
        'metode_pembayaran' => $request->metode_pembayaran,
        ]);

            return response()->json([
            'message' => 'create Pembayaran',
            'data' => $pembayaran
        ], 201);

        // $pembayaran = Pembayaran::create([
        //         'reservasi_id' => $request->reservasi_id,
        //     'tanggal_bayar' => $request->tanggal_bayar,
        //     'metode_pembayaran' => $request->metode_pembayaran,

        // ]);

        // return response()->json([
        //     'message' => 'Create pembayaran successful',
        //     'data' => $pembayaran
        // ], 201);
    }

    public function destroy($id)
    {
        Pembayaran::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'delete pembayaran successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

      $validator = Validator::make($request->all(), [
            'reservasi_id' => 'required|exists:reservasis,id',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required|in:tunai,transfer',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $pembayaran->update([
            'reservasi_id' => $request->reservasi_id,
            'tanggal_bayar' => $request->tanggal_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            

        ]);

        return response()->json([
            'message' => 'Update pembayaran Successful',
            'data' => $pembayaran
        ], 200);
    }
}
