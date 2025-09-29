<?php

namespace App\Services\Auth;

use App\Enums\OtpReason;
use App\Enums\UserType;
use App\Models\User;
use App\Services\MailService;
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
    
    protected MailService $mailService;
    public function __construct(MailService $mailService)
    {
        $this->mailService = $mailService;
    }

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
                'user_type'  => UserType::USER->value, // default
                'role'       => null,   // role only matters for admin/merchant
                'status'     => true,
                'email_verified' => false,
                'otp' => rand(100000, 999999), // Example: 6-digit code
                'otp_reason' => OtpReason::REGISTRATION->value,
                'otp_expires_at' => now()->addMinutes(10),

            ]);

            $token = JWTAuth::fromUser($user);

            //send signup otp mail
            $this->mailService->sendMail(
                to: $user->email,
                subject: 'Verify your email',
                template: 'otp',
                data: [
                    'firstname' => explode(' ', trim($user->name))[0] ?? $user->name,
                    'otp'       => $user->otp,
                ]
            );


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
            $email = $data['email'];
            $user = User::whereEmail($email)->first();

            if (!$user) {
                return $this->errorResponse(null, Response::HTTP_NOT_FOUND, 'User with this email not found');
            }

            // Manually create reset token
            $token = Password::getRepository()->create($user);
            // Send reset email
            $this->mailService->sendMail(
                to: $user->email,
                subject: 'Reset your password',
                template: 'reset-password',
                data: [
                    'firstname' => explode(' ', trim($user->name))[0] ?? $user->name,
                    'token'     => $token,
                ],
                queue: false

            );

            return $this->successResponse(null, Response::HTTP_OK, 'Password reset link sent to your email');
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
            $email    = $data['email'];
            $token    = $data['token'];
            $password = $data['password'];

            $credentials = [
                'email'                 => $email,
                'token'                 => $token,
                'password'              => $password,
                'password_confirmation' => $password,
            ];

            $status = Password::reset(
                $credentials,
                function (User $user, string $password) {
                    $user->forceFill([
                        'password'       => Hash::make($password),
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

            if ($user->email_verified) {
                return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, 'Account already verified');
            }

            // Example: match token/code stored in DB
            if ($user->otp !== $data['otp']) {
                return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, 'Invalid verification code');
            }
            if ($user->otp_expires_at < now()) {
                return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, 'Verification code has expired');
            }

            $user->email_verified_at = now();
            $user->email_verified = true;
            $user->otp = null;
            $user->save();

            return $this->successResponse($user, Response::HTTP_OK, 'Account verified successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(null, Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    public function newOtp (array $data)
    {
        try {
            $email = $data['email'];
            $reason = $data['reason'];
            
            $user = User::whereEmail($email)->first();

            if (!$user) {
                return $this->errorResponse(null, Response::HTTP_NOT_FOUND, 'User with this mail not found');
            }

            //validate reason
            if (!in_array($reason, array_column(OtpReason::cases(), 'value'))) {
                return $this->errorResponse(null, Response::HTTP_BAD_REQUEST, 'Invalid OTP reason');
            }

            $user->otp = rand(100000, 999999); // Example: 6-digit code
            $user->otp_reason = $reason;
            $user->otp_expires_at = now()->addMinutes(10);
            $user->save();

            //TODO: Send out mail for thee otp
            $subject = match ($reason) {
                OtpReason::REGISTRATION->value => 'Verify your email',
                OtpReason::PASSWORD_RESET->value => 'Your password reset OTP',
                default => 'Your OTP code',
            };
            $this->mailService->sendMail(
                to: $user->email,
                subject: $subject,
                template: 'otp',
                data: [
                    'firstname' => explode(' ', trim($user->name))[0] ?? $user->name,
                    'otp'       => $user->otp,
                ],
                queue: false
            );
            return $this->successResponse(null, Response::HTTP_OK, 'New OTP generated and sent successfully');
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
