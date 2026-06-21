<x-mail::message>
# New Contact Message

**From:** {{ $contactMessage->name }}  
**Email:** {{ $contactMessage->email }}  
**Received:** {{ $contactMessage->created_at->format('Y-m-d H:i') }}

---

{{ $contactMessage->message }}

<x-mail::button :url="route('admin.messages.show', $contactMessage)">
View in Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
