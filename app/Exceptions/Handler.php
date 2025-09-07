<?php

namespace App\Exceptions;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Psr\Log\LogLevel;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Throwable;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler implements ExceptionHandlerContract
{
    protected $levels = [];

    protected $dontReport = [
        TokenExpiredException::class,
        TokenInvalidException::class,
        JWTException::class,
        AuthenticationException::class,
        ModelNotFoundException::class,
        NotFoundHttpException::class,
        TooManyRequestsHttpException::class,
        HttpException::class,
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            Log::error($e);
        });
    }

    public function render($request, Throwable $e)
    {

        // Force JSON for all /api/* requests
        if ($request->is('api/*') || $request->wantsJson()) {

            // Validation errors
            if ($e instanceof ValidationException) {
                return $this->handleValidationException($e);
            }

            // JWT errors
            if ($e instanceof TokenExpiredException) {
                return $this->buildResponse('Token has expired', 401);
            }
            if ($e instanceof TokenInvalidException) {
                return $this->buildResponse('Token is invalid', 401);
            }
            if ($e instanceof JWTException) {
                return $this->buildResponse('Token is missing', 401);
            }

            // Model not found
            if ($e instanceof ModelNotFoundException) {
                return $this->buildResponse('Resource not found', 404);
            }

            // Authentication errors
            if ($e instanceof AuthenticationException) {
                return $this->buildResponse($e->getMessage() ?: 'Unauthenticated', 401);
            }

            // Route not found
            if ($e instanceof NotFoundHttpException) {
                return $this->buildResponse('Endpoint not found', 404);
            }

            // Rate limiting
            if ($e instanceof TooManyRequestsHttpException) {
                return $this->buildResponse('Too many requests. Please try again later.', 429);
            }

            // General HTTP exceptions
            if ($e instanceof HttpException) {
                return $this->buildResponse($e->getMessage() ?: 'HTTP Error', $e->getStatusCode());
            }

            // Guzzle / third-party API exceptions
            if ($e instanceof GuzzleException) {
                return $this->buildResponse('Server error: third-party service issue', 500);
            }

            // Fallback: unexpected errors
            return $this->buildResponse(
                app()->environment('production')
                    ? 'An unexpected error occurred. Please try again later.'
                    : $e->getMessage(),
                500,
                $e
            );
        }

        // For non-API requests, fallback to default Laravel behavior (HTML pages)
        return parent::render($request, $e);
    }

    protected function handleValidationException(ValidationException $e)
    {
        return response()->json([
            'status' => false,
            'status_code' => 400,
            'message' => 'Invalid data provided',
            'errors' => $e->errors(),
        ], 400);
    }

    protected function buildResponse(string $message, int $statusCode = 500, ?Throwable $e = null)
    {
        $response = [
            'status' => false,
            'statusCode' => $statusCode,
            'message' => $message,
            'path' => request()->path(),
            'errors' => null,
        ];

        if ($e && !app()->environment('production')) {
            $response['errors'] = [
                'exception' => get_class($e),
                'trace' => $e->getTrace(),
            ];
        }

        return response()->json($response, $statusCode);
    }
}
