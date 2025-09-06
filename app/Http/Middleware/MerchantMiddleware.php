<?php

namespace App\Http\Middleware;

use App\Enums\UserType;
use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class MerchantMiddleware
{
    use ApiResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (!$user || $user->user_type !== UserType::MERCHANT->value) {
                return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, "Unauthorized user access");
            }
        } catch (TokenExpiredException $e) {
            return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, "Token has expired, please login again.");
        } catch (TokenInvalidException $e) {
            return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, "Token is invalid.");
        } catch (JWTException $e) {
            return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, "Token is missing.");
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, "Unauthorized user access.");
        }

        return $next($request);
    }
}
