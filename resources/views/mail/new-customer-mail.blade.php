<x-mail::message>
# Welcome to {{ config('app.name') }}!

Hi {{ $payload['member']->email }}

Your new account is ready! Please sign in using this link first, so you can finish setting up your account.

<x-mail::button :url="$link">
    Log In
</x-mail::button>

Thanks,<br>
The {{ config('app.name') }} Team

##### PS -- if that link doesn't work in your browser, you can just copy and paste this link: {{$link}}
</x-mail::message>
