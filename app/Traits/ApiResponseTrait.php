<?php
namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponseTrait
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $code = 200
    ): JsonResponse {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function error(
        string $message = 'Error',
        int $code = 500,
        mixed $errors = null
    ): JsonResponse {
        return response()->json(array_filter([
            'status'  => 'error',
            'message' => $message,
            'errors'  => $errors,
        ]), $code);
    }

    protected function paginated(
        mixed $resource,
        LengthAwarePaginator $paginator,
        string $message = 'Fetched successfully'
    ): JsonResponse {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $resource,
            'meta'    => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }
}