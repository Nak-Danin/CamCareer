<x-mail::message>
    # New contact message

    **From:** {{ $contact->name }} ({{ $contact->email }})
    **Sender type:** {{ $contact->sender_type ?? 'guest' }}
    **Subject:** {{ $contact->subject }}

    <x-mail::panel>
        {{ $contact->message }}
    </x-mail::panel>
</x-mail::message>