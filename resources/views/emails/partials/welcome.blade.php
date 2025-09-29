@extends('emails.layouts.base')

@section('content')
<p>Hello {{ $firstname }},</p>
<p>Welcome to {{ $appName ?? config('app.name') }} 🎉</p>
<p>We’re glad to have you onboard. Start exploring today!</p>
@endsection
