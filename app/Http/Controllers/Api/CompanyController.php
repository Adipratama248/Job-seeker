<?php

namespace App\Http\Controllers\Api;
use App\Models\Company;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class CompanyController
{
    public function index(Request $request)
    {
        $companies = Company::where('user_id', $request->user()->id)->get();
        
        if ($companies->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum menambahkan company'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Data perusahaan Anda berhasil diambil',
            'data' => $companies
        ], 200);
    }

    public function getAllCompanies()
    {
        $companies = Company::all();
        
        if ($companies->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada perusahaan yang tersedia'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data semua perusahaan berhasil diambil',
            'data' => $companies
        ], 200);
    }

    public function show($id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Data perusahaan berhasil diambil',
            'data' => $company
        ], 200);
    }

    public function registerCompany(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'address'     => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Ambil user_id dari authenticated user
        $data = $request->all();
        $data['user_id'] = $request->user()->id;

        $company = Company::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Perusahaan berhasil didaftarkan',
            'data' => $company
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan'
            ], 404);
        }

        // Cek apakah user yang login adalah pemilik company
        if ($company->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berhak mengupdate perusahaan ini'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:255',
            'address'     => 'sometimes|required|string|max:255',
            'phone'       => 'sometimes|required|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $company->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Perusahaan berhasil diupdate',
            'data' => $company
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan'
            ], 404);
        }

        // Cek apakah user yang login adalah pemilik company
        if ($company->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berhak menghapus perusahaan ini'
            ], 403);
        }

        $company->delete();
        return response()->json([
            'success' => true,
            'message' => 'Perusahaan berhasil dihapus'
        ], 200);
    }
}
