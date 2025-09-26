<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

abstract class Controller
{
    /**
     * Return a successful response.
     */
    protected function successfulResponse($data = null, string $message = 'Operation successful', int $statusCode = Response::HTTP_OK): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'execution_time' => (microtime(true) - LARAVEL_START) * 1000 . ' ms',
        ], $statusCode);
    }

    /**
     * Return an error response.
     */
    protected function errorResponse(string $message = 'Operation failed', $errors = null, int $statusCode = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'execution_time' => (microtime(true) - LARAVEL_START) * 1000 . ' ms',
        ], $statusCode);
    }

    /**
     * Return a paginated response.
     */
    protected function paginatedResponse($data, string $message = 'Data retrieved successfully'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ],
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'execution_time' => (microtime(true) - LARAVEL_START) * 1000 . ' ms',
        ]);
    }
}
