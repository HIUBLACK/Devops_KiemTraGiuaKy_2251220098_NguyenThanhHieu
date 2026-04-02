<?php

namespace App\Http\Controllers;

class InfoController extends Controller
{
    /**
     * Hiển thị thông tin cá nhân sinh viên
     * GET /about
     */
    public function about()
    {
        $studentInfo = [
            'name' => 'Nguyễn Thanh Hiếu',
            'studentId' => '2251220098',
            'class' => '22CT2',
            'university' => 'Trường Đại Học Kiến Trúc Đà Nẵng',
        ];

        return view('pages.about', $studentInfo);
    }

    /**
     * Health Check endpoint
     * GET /health
     */
    public function health()
    {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
            'service' => 'fruit-shop-api',
        ], 200);
    }
}
