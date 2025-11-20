<x-mail::message>
# Request Submitted Successfully

Hello {{ $request->user->name }},

Thank you for your request. We have received it and will process it shortly.

**Request Code:** {{ $request->request_code }}
**Title:** {{ $request->title }}
**Event Date:** {{ \Carbon\Carbon::parse($request->event_date)->format('F j, Y') }}

You can view the full details of your request by clicking the button below.

<x-mail::button :url="route('requests.show', $request->id)">
View Request
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>