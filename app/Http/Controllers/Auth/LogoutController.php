<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        // Hapus hanya token yang sedang digunakan
        $token = $request->user()->currentAccessToken();

        if (! $token) {
            // Tidak ada token aktif untuk dihapus
            return response()->json([
                'message' => 'Tidak ada token aktif'
            ], 400);
        }

        try {
            $token->delete();

            return response()->json([
                'message' => 'Logout berhasil'
            ], 200);
        } catch (\Throwable $e) {
            // Log error untuk debugging server
            if (function_exists('logger')) {
                logger('Logout error: ' . $e->getMessage());
            } else {
                Log::error('Logout error: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Gagal logout'
            ], 500);
        }
    }
}
