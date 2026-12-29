<?php

namespace App\Http\Controllers;

use App\Services\SvgCaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaptchaController extends Controller
{
    private const ALLOWED_CONTEXTS = ['login', 'register', 'admin_login'];

    public function refresh(Request $request, string $context, SvgCaptchaService $captcha): JsonResponse
    {
        if (! in_array($context, self::ALLOWED_CONTEXTS, true)) {
            abort(404);
        }

        $generated = $captcha->generate($request, $context);

        return response()->json([
            'svg' => $generated['svg'],
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
