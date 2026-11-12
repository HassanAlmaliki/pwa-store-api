<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponse
{
    /**
     * Return a standardized success JSON response.
     */
    protected function successResponse(
        mixed $data = null,
        ?string $message = null,
        int $code = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message ?? __('messages.success'),
            'data' => $data,
            'errors' => null,
        ], $code);
    }

    /**
     * Return a standardized error JSON response.
     */
    protected function errorResponse(
        ?string $message = null,
        int $code = Response::HTTP_BAD_REQUEST,
        mixed $errors = null,
        mixed $data = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message ?? __('messages.error'),
            'data' => $data,
            'errors' => $errors,
        ], $code);
    }
}

