<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponse
{
    // public function successResponse($statusCode = Response::HTTP_OK, $message = 'Successful'): JsonResponse
    // {
    //     $response = [
    //         'status' => true,
    //         'statusCode' => $statusCode,
    //         'message' => $message,
    //         'data' => null
    //     ];
    //     return response()->json($response, $statusCode);
    // }

    public function successResponse($data = null, $statusCode = Response::HTTP_OK, $message = 'Successful'): JsonResponse
    {
        $response = [
            'status' => true,
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data
        ];
        return response()->json($response, $statusCode);
    }

    public function errorResponse($data = null, $statusCode = Response::HTTP_BAD_REQUEST, $message = 'Error'): JsonResponse
    {
        $response = [
            'status' => false,
            'statusCode' => $statusCode,
            'message' => $message,
            'errors' => $data,
        ];
        return response()->json($response,$statusCode);
    }

    // public function errorDataResponse($data, $statusCode = Response::HTTP_BAD_REQUEST, $message = 'Error'): JsonResponse
    // {
    //     $response = [
    //         'status' => false,
    //         'statusCode' => $statusCode,
    //         'message' => $message,
    //         'errors' => $data,
    //     ];
    //     return response()->json($response, $statusCode);
    // }
}
