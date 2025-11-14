<?php

namespace App\Http\Controllers\Api;
use App\Models\Portofolio;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PortofolioController
{
    public function index(Request $request)
    {
        $society = \App\Models\Society::where('user_id', $request->user()->id)->first();
        
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society tidak ditemukan'
            ], 404);
        }

        $portofolios = Portofolio::where('society_id', $society->id)->get();
        
        if ($portofolios->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum membuat portofolio'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data portofolio Anda berhasil diambil',
            'data' => $portofolios
        ], 200);
    }

    public function show($id)
    {
        $portofolio = Portofolio::find($id);
        if (!$portofolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portofolio tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Data portofolio berhasil diambil',
            'data' => $portofolio
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'skill'       => 'required|string|max:255',
            'description' => 'required|string',
            'file'        => 'required|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ], [
            'skill.required' => 'Skill harus diisi',
            'description.required' => 'Deskripsi harus diisi',
            'file.required' => 'File portofolio harus diunggah',
            'file.file' => 'File harus berupa file yang valid',
            'file.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG',
            'file.max' => 'Ukuran file maksimal 5MB',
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

        $data = $request->only(['skill', 'description']);
        $data['society_id'] = $society->id;

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('portofolios', $filename, 'public');
            $data['file'] = $filename;
        }

        $portofolio = Portofolio::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Portofolio berhasil dibuat',
            'data' => $portofolio
        ], 201);
    }

    public function update(Request $request)
    {
        $society = \App\Models\Society::where('user_id', $request->user()->id)->first();
        
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society tidak ditemukan'
            ], 404);
        }

        $portofolio = Portofolio::where('society_id', $society->id)->first();
        if (!$portofolio) {
            return response()->json([
                'success' => false,
                'message' => 'Portofolio Anda tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'skill'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'file'        => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ], [
            'skill.required' => 'Skill harus diisi',
            'description.required' => 'Deskripsi harus diisi',
            'file.file' => 'File harus berupa file yang valid',
            'file.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG',
            'file.max' => 'Ukuran file maksimal 5MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['skill', 'description']);

        // Handle file upload jika ada
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('portofolios', $filename, 'public');
            $data['file'] = $filename;
        }
        // Jika tidak ada file baru, tetap gunakan file lama (tidak perlu assign ke data)

        $portofolio->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Portofolio berhasil diupdate',
            'data' => $portofolio
        ], 200);
    }

    public function destroy(Request $request)
    {
        $society = \App\Models\Society::where('user_id', $request->user()->id)->first();
        
        if (!$society) {
            return response()->json([
                'success' => false,
                'message' => 'Profil society tidak ditemukan'
            ], 404);
        }

        $portofolio = Portofolio::where('society_id', $society->id)->first();
        if (!$portofolio) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berhak menghapus portofolio ini'
            ], 403);
        }
        $portofolio->delete();
        return response()->json([
            'success' => true,
            'message' => 'Portofolio berhasil dihapus'
        ], 200);
    }
}
