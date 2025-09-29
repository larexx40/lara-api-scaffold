@extends('emails.layouts.base')

@section('content')
<p>Hello {{ $firstname }},</p>
<p>Your OTP is: <strong>{{ $otp }}</strong></p>
<p>This code will expire in 10 minutes.</p>
<p>If you did not request this code, please ignore this email.</p>
@endsection
