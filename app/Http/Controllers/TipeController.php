<?php

namespace App\Http\Controllers;
use App\Models\Tipe;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class TipeController extends Controller
{
    public function index() 
    {
        $tipe = Tipe::all();

        return response()->json([
            'message' => 'Get All tipe Successful',
            'data' => [
                'tamu' => $tipe
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_tipe' => 'required|in:deluxe,suite', 
            'harga_per_malam' => 'required|integer|min:1',
            'kapasitas' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $tipe = Tipe::create([
           'nama_tipe' => $request->nama_tipe,
            'harga_per_malam' => $request->harga_per_malam,
            'kapasitas' => $request->kapasitas,
        ]);

        return response()->json([
            'message' => 'Create tipe Sucessful',
            'data' => $tipe
        ], 201);
    }

    public function destroy($id)
    {
        Tipe::destroy($id);

        return response()->json([
            'status' => 'successful',
            'message' => 'Delete tipe successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
       $tipe = Tipe::findOrFail($id);
      $validator = Validator::make($request->all(), [
              'nama_tipe' => 'required|in:deluxe,suite', 
            'harga_per_malam' => 'required|integer|min:1',
            'kapasitas' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $tipe->update([
              'nama_tipe' => $request->nama_tipe,
            'harga_per_malam' => $request->harga_per_malam,
            'kapasitas' => $request->kapasitas,
        ]);
    return response()->json([
        'message' => 'Update tipe successful',
        'data' => $tipe
    ], 200);
    }

 

}
