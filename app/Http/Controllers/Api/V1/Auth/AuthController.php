<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Auth\ForgotPasswordRequest;
use App\Http\Requests\User\Auth\LoginRequest;
use App\Http\Requests\User\Auth\NewOtpRequest;
use App\Http\Requests\User\Auth\RegisterRequest;
use App\Http\Requests\User\Auth\ResetPasswordRequest;
use App\Http\Requests\User\Auth\VerifyAccountRequest;
use App\Services\Auth\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
    {
        $input = $request->validated();
        return $this->authService->register($input);
    }

    public function login(LoginRequest $request)
    {
        $input = $request->validated();
        return $this->authService->login($input);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $input = $request->validated();
        return $this->authService->forgotPassword($input);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $input = $request->validated();
        return $this->authService->resetPassword($input);
    }

    public function verifyAccount(VerifyAccountRequest $request)
    {
        $input = $request->validated();
        return $this->authService->verifyAccount($input);
    }

    public function refreshToken(Request $request)
    {
        $refreshToken = $request->input('refreshToken') ?? $request->header('Refresh-Token');
        if (!$refreshToken) {
            return $this->errorResponse(null, 401, 'Refresh token is required');
        }
        return $this->authService->refreshToken($refreshToken);
    }

    public function newOtp(NewOtpRequest $request)
    {
        $input = $request->validated();
        return $this->authService->newOtp($input);
    }

    public function logout()
    {
        return $this->authService->logout();
    }
    
}
