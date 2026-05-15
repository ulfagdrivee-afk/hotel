<?php

namespace App\Http\Controllers;
use App\Models\Kamar;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::with('tipe')->get();
        $data = $kamar->map(function($kamar) {
            return [
                'id' => $kamar->id,
                'no_kamar' => $kamar->no_kamar,
                'tipe_id' => $kamar->tipe_id,
                'status_kamar' => $kamar->status_kamar,
                'created_at' => $kamar->created_at,
                'updated_at' => $kamar->updated_at,
            ];
        });

        return response()->json([
            'message' => 'Get all Kamar successful',
            'data' => [
                'kamar' => $kamar
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_kamar' => 'required|integer|min:1',
            'tipe_id' => 'required|exists:tipes,id',
            'status_kamar' => 'required|in:tersedia,terisi,maintenance',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $kamar = Kamar::create([
            'no_kamar' => $request->no_kamar,
            'tipe_id' => $request->tipe_id,
            'tipe_kamar' => $request->status_kamar,
        ]);

        return response()->json([
            'message' => 'Create kamar successful',
            'data' => $kamar
        ], 201);
    }

    public function destroy($id)
    {
        Kamar::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'delete Kamar successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

      $validator = Validator::make($request->all(), [
            'no_kamar' => 'required|integer|min:1',
            'tipe_id' => 'required|exists:tipes,id',
            
            'status_kamar' => 'required|in:tersedia,terisi,maintenance',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $kamar->update([
            'no_kamar' => $request->no_kamar,
            'tipe_id' => $request->tipe_id,
            'status_kamar' => $request->status_kamar,

        ]);

        return response()->json([
            'message' => 'Update Kamar Successful',
            'data' => $kamar
        ], 200);
    }
}
