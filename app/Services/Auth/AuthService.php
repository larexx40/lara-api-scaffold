<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class AuthService
{
    use ApiResponse;

    /**
     * Register new user
     */
    public function register(array $data)
    {
        try {
            $user = User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make($data['password']),
                'gender'     => $data['gender'] ?? null,
                'birthday'   => $data['birthday'] ?? null,
                'address'    => $data['address'] ?? null,
                'city'       => $data['city'] ?? null,
                'country'    => $data['country'] ?? null,
                'phone_number'   => $data['phone_number'] ?? null,
                'profile_picture' => $data['profile_picture'] ?? null,
                'user_type'  => 'user', // default
                'role'       => null,   // role only matters for admin/merchant
                'status'     => true,
                'email_verified' => false,
                'verification_code' => rand(100000, 999999), // Example: 6-digit code
                'otp_reason' => 'registration',
                'otp_expires_at' => now()->addMinutes(10),

            ]);

            $token = JWTAuth::fromUser($user);

            return $this->successResponse([
                'user'  => $user,
                'token' => $token,
            ], Response::HTTP_CREATED, 'User registered successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    /**
     * Login user
     */
    public function login(array $data)
    {
        $email = $data['email'];
        $password = $data['password'];
        try {
            // Step 1: Find user by email
            $user = User::where('email', $email)->first();

            if (!$user) {
                return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, 'Invalid email or password');
            }
            if (!Hash::check($password, $user->password)) {
                return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, 'Invalid email or password');
            }

            if (!$user->status) {
                return $this->errorResponse(null, Response::HTTP_FORBIDDEN, 'Your account is inactive. Please contact support.');
            }

            if (!$user->email_verified) {
                return $this->errorResponse(null, Response::HTTP_FORBIDDEN, 'Please verify your email before logging in.');
            }


            $accessToken  = Auth::setTTL(60)->login($user);       // 1 hour
            $refreshToken = Auth::setTTL(43200)->login($user);    // 30 days

            return $this->successResponse([
                'user'  => Auth::user(),
                'accessToken' => $accessToken,
                'refreshToken' => $refreshToken,
            ], Response::HTTP_OK, 'Login successful');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return $this->successResponse(null, Response::HTTP_OK, 'Successfully logged out');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    /**
     * Forgot Password (send reset link)
     */
    public function forgotPassword(array $data)
    {
        try {
            $status = Password::sendResetLink(['email' => $data['email']]);

            if ($status === Password::RESET_LINK_SENT) {
                return $this->successResponse(null, Response::HTTP_OK, __($status));
            }

            return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, __($status));
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    /**
     * Reset Password
     */
    public function resetPassword(array $data)
    {
        try {
            $status = Password::reset(
                $data,
                function (User $user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return $this->successResponse(null, Response::HTTP_OK, __($status));
            }

            return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, __($status));
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    /**
     * Verify account (example via code sent in email/SMS)
     */
    public function verifyAccount(array $data)
    {
        try {
            $user = User::where('email', $data['email'])->first();

            if (!$user) {
                return $this->errorResponse(null, Response::HTTP_NOT_FOUND, 'User not found');
            }

            // Example: match token/code stored in DB
            if ($user->verification_code !== $data['code']) {
                return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, 'Invalid verification code');
            }

            $user->email_verified_at = now();
            $user->email_verified = true;
            $user->verification_code = null;
            $user->save();

            return $this->successResponse($user, Response::HTTP_OK, 'Account verified successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    public function refreshToken($refreshToken)
    {
        try {
            $newAccessToken = Auth::setToken($refreshToken)->setTTL(60)->refresh();

            $response = [
                'accessToken' => $newAccessToken,
            ];
            return $this->successResponse($response, Response::HTTP_OK, 'Token refreshed successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_UNAUTHORIZED, 'Invalid or expired refresh token');
        }
    }
}
