<?php

namespace App\Http\Response;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ApiResponse
{
    /**
     * Return a successful response.
     */
    public static function success(
        $data = null, 
        string $message = 'Operation completed successfully', 
        int $status = HttpResponse::HTTP_OK
    ): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }

    /**
     * Return a successful response with resource data.
     */
    public static function resource(
        JsonResource|ResourceCollection $resource, 
        string $message = 'Data retrieved successfully',
        int $status = HttpResponse::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $resource,
        ], $status);
    }

    /**
     * Return a successful response for created resources.
     */
    public static function created(
        $data = null, 
        string $message = 'Resource created successfully'
    ): JsonResponse {
        return self::success($data, $message, HttpResponse::HTTP_CREATED);
    }

    /**
     * Return an error response.
     */
    public static function error(
        string $message = 'An error occurred', 
        int $status = HttpResponse::HTTP_BAD_REQUEST,
        $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }

    /**
     * Return a validation error response.
     */
    public static function validationError(
        $errors, 
        string $message = 'The given data was invalid'
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Return a not found error response.
     */
    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, HttpResponse::HTTP_NOT_FOUND);
    }

    /**
     * Return an unauthorized error response.
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error($message, HttpResponse::HTTP_UNAUTHORIZED);
    }

    /**
     * Return a forbidden error response.
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error($message, HttpResponse::HTTP_FORBIDDEN);
    }

    /**
     * Return a conflict error response.
     */
    public static function conflict(string $message = 'Conflict occurred'): JsonResponse
    {
        return self::error($message, HttpResponse::HTTP_CONFLICT);
    }

    /**
     * Return a server error response.
     */
    public static function serverError(string $message = 'Internal server error'): JsonResponse
    {
        return self::error($message, HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Return a paginated resource response.
     */
    public static function paginated(
        ResourceCollection $collection, 
        string $message = 'Data retrieved successfully'
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'data' => $collection->resource->items(),
                'current_page' => $collection->resource->currentPage(),
                'per_page' => $collection->resource->perPage(),
                'total' => $collection->resource->total(),
                'last_page' => $collection->resource->lastPage(),
                'from' => $collection->resource->firstItem(),
                'to' => $collection->resource->lastItem(),
                'has_more_pages' => $collection->resource->hasMorePages(),
            ]
        ]);
    }

    /**
     * Return a no content response.
     */
    public static function noContent(): JsonResponse
    {
        return response()->json(null, HttpResponse::HTTP_NO_CONTENT);
    }
}