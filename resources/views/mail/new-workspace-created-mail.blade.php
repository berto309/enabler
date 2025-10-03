<x-mail::message>
# Welcome to {{ config('app.name') }}!

Hi {{ $payload['member']->email }}

A new workspace has been created by {{ $name }} using email {{ $email}}.
Click the button below to view more information about the workspace.

<x-mail::button :url="{{ route('login') }}">
    View customers
</x-mail::button>

Thanks,<br>
The {{ config('app.name') }} Team

##### PS -- if that link doesn't work in your browser, you can just copy and paste this link: {{ route('login') }}
</x-mail::message>
