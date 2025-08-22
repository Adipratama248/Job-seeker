<?php

namespace App\Http\Controllers;
use App\Models\Portofolio;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PortofolioController
{
    public function index()
    {
        $portofolios = Portofolio::all();
        return response()->json($portofolios);
    }

    public function show($id)
    {
        $portofolio = Portofolio::find($id);
        if (!$portofolio) {
            return response()->json(['message' => 'Portofolio not found'], 404);
        }
        return response()->json($portofolio);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'address'     => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $portofolio = Portofolio::create($request->all());
        return response()->json($portofolio, 201);
    }

    public function update(Request $request, $id)
    {
        $portofolio = Portofolio::find($id);
        if (!$portofolio) {
            return response()->json(['message' => 'Portofolio not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:255',
            'address'     => 'sometimes|required|string|max:255',
            'phone'       => 'sometimes|required|string|max:20',
            'description' => 'nullable|string',
            'user_id'     => 'sometimes|required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $portofolio->update($request->all());
        return response()->json($portofolio);
    }

    public function destroy($id)
    {
        $portofolio = Portofolio::find($id);
        if (!$portofolio) {
            return response()->json(['message' => 'Portofolio not found'], 404);
        }
        $portofolio->delete();
        return response()->json(['message' => 'Portofolio deleted successfully']);
    }
}
