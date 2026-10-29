<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Helpers that return JSON responses in one consistent format.
 * Add "use ApiResponses;" inside any controller to use them.
 */
trait ApiResponses
{
    // Shortcut for a 200 OK response.
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    // General success response; the status code goes in the body and the HTTP status.
    protected function success(string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data'    => $data,
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }

    // Error response with a single message (e.g. "Invalid credentials").
    protected function error(string $message, int $statusCode): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }
    // 403 Forbidden: the user is logged in but is not allowed to do this.
    protected function notAuthorized(string $message): JsonResponse
    {
        return $this->error($message, 403);
    }
}