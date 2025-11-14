<?php

namespace App\Http\Controllers\Api;
use App\Models\Position_applied;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class Position_AppliedController
{
    public function index(Request $request)
    {

    // Jika user adalah Society, hanya tampilkan aplikasi miliknya
    if ($request->user()->role === 'Society') {
        // Ambil society_id berdasarkan user_id yang login
        $society = \App\Models\Society::where('user_id', $request->user()->id)->first();
        
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Society profile not found. Please complete your profile first.'
            ], 404);
        }
        
        $positions = Position_applied::where('society_id', $society->id)->get();
        
        if ($positions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum mengajukan aplikasi untuk posisi apapun'
            ], 404);
        }
    } else {
        // Jika HRD, tampilkan semua aplikasi
        $positions = Position_applied::all();
        
        if ($positions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada yang mengajukan aplikasi'
            ], 404);
        }
    }
    
    return response()->json([
        'success' => true,
        'message' => 'Data aplikasi berhasil diambil',
        'data' => $positions
    ]);

    }

    public function show($id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json([
                'success' => false,
                'message' => 'Data aplikasi tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Data aplikasi berhasil diambil',
            'data' => $position
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'available_position_id' => 'required|exists:available_position,id',
        ], [
            'available_position_id.required' => 'Posisi yang tersedia harus dipilih',
            'available_position_id.exists' => 'Posisi yang dipilih tidak ditemukan',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Ambil society_id dari authenticated user
        $society = \App\Models\Society::where('user_id', $request->user()->id)->first();
        
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society tidak ditemukan. Silakan lengkapi profil terlebih dahulu.'
            ], 404);
        }

        $data = $request->only(['available_position_id']);
        $data['society_id'] = $society->id;
        $data['status'] = 'PENDING'; // Default status
        $data['apply_date'] = now()->toDateString(); // Default apply_date ke hari ini
        $data['description'] = ''; // Default description kosong

        $position = Position_applied::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Aplikasi berhasil diajukan',
            'data' => $position
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json([
                'success' => false,
                'message' => 'Data aplikasi tidak ditemukan'
            ], 404);
        }

        // Hanya HRD yang bisa update status
        if ($request->user()->role !== 'HRD') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya HRD yang dapat mengubah status aplikasi'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:PENDING,ACCEPTED,REJECTED',
        ], [
            'status.required' => 'Status harus diisi',
            'status.in' => 'Status harus PENDING, ACCEPTED, atau REJECTED',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $position->update(['status' => $request->input('status')]);
        return response()->json([
            'success' => true,
            'message' => 'Status aplikasi berhasil diupdate',
            'data' => $position
        ], 200);
    }

    public function destroy($id)
    {
        $position = Position_applied::find($id);
        if (!$position) {
            return response()->json([
                'success' => false,
                'message' => 'Data aplikasi tidak ditemukan'
            ], 404);
        }
        $position->delete();
        return response()->json([
            'success' => true,
            'message' => 'Aplikasi berhasil dihapus'
        ], 200);
    }
}
