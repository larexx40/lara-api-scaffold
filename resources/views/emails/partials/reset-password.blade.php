@extends('emails.layouts.base')

@section('content')
<p>Hello {{ $firstname }},</p>
<p>Click the link below to reset your password:</p>
<p><a href="{{ $resetUrl }}" target="_blank">Reset Password</a></p>
<p>This link will expire in 30 minutes.</p>
@endsection
