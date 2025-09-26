<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

abstract class BaseService
{
    /**
     * Standard success response format.
     */
    protected function successResponse($data = null, string $message = 'Operation successful', int $code = Response::HTTP_OK): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'status' => $code
        ];
    }

    /**
     * Standard error response format.
     */
    protected function errorResponse(string $message = 'Operation failed', int $code = Response::HTTP_BAD_REQUEST, $errors = null): array
    {
        return [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'status' => $code
        ];
    }

    /**
     * Format validation errors.
     */
    protected function validationErrorResponse($errors, string $message = 'Validation failed'): array
    {
        return $this->errorResponse($message, Response::HTTP_UNPROCESSABLE_ENTITY, $errors);
    }

    /**
     * Handle service exceptions.
     */
    protected function handleException(\Exception $e, string $message = 'An error occurred'): array
    {
        Log::error($message . ': ' . $e->getMessage(), [
            'exception' => $e,
            'trace' => $e->getTraceAsString()
        ]);

        return $this->errorResponse($message, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}