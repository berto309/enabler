
@component('mail::message')
### Hello {{ $email }},


You are receiving this email because we received a password reset request for your account.

@component('mail::button', ['url' => $link])
Reset Password
@endcomponent

This password reset link will expire in {{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire') }} minutes.
If you did not request a password reset, no further action is required.
<br/>

##### If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:: {{$link}}
<br/>

Thanks,<br>
The {{ config('app.name') }} Team
@endcomponent
