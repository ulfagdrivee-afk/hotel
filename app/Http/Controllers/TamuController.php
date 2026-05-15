<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index() 
    {
        $tamu = Tamu::all();

        return response()->json([
            'message' => 'Get All Tamu Successful',
            'data' => [
                'tamu' => $tamu
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|integer|min:1',
            'email' => 'required|string|max:255',
            'no_identitas' => 'required|in:ktp,paspor',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $tamu = Tamu::create([
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'no_identitas' => $request->no_identitas,
        ]);

        return response()->json([
            'message' => 'Create Tamu Sucessful',
            'data' => $tamu
        ], 201);
    }

    public function destroy($id)
    {
        Tamu::destroy($id);

        return response()->json([
            'status' => 'successful',
            'message' => 'Delete tamu successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
       $tamu = Tamu::findOrFail($id);
      $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|integer|min:1',
            'email' => 'required|string|max:255',
            'no_identitas' => 'required|in:ktp,paspor',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $tamu->update([
              'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'no_identitas' => $request->no_identitas,
        ]);
    return response()->json([
        'message' => 'Update Tamu successful',
        'data' => $tamu
    ], 200);
    }

 

}
