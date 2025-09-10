@component('mail::message')
# Hello {{ $name }}

Your One-Time Password (OTP) for accessing the QMS system is:

@component('mail::panel')
# {{ $otp }}
@endcomponent

This OTP will expire in 15 minutes. Please use it to set up your account.

@component('mail::button', ['url' => config('app.url')])
Go to QMS System
@endcomponent

If you did not request this OTP, please ignore this email.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
