<x-mail::message>
{{-- Header --}}
# Update on Your Request: {{ $request->request_code }}

Hello **{{ $request->user->name }}**,

Your service request, **"{{ $request->title }}"**, has been fully processed. The final status is **{{ $request->status }}**.

Please find a detailed summary of each item below.

<x-mail::panel>
**Request Code:** {{ $request->request_code }} <br>
**Event Date:** {{ \Carbon\Carbon::parse($request->event_date)->format('F j, Y') }} <br>
**Overall Status:** <span style="font-weight: bold; color: {{ $headerColor }}">{{ $request->status }}</span>
</x-mail::panel>

---

## Item Summary & Remarks

@foreach($request->items as $item)
### {{ $item->item_name }}

<x-mail::table>
| Status | Details |
|:--------|:---------|
| <span style="font-weight: bold; color: {{ ($item->status === 'Provided' || $item->status === 'Completed') ? '#28a745' : '#dc3545' }}">{{ $item->status }}</span> | @if($item->status === 'Rejected' && $item->remarks) **Reason:** *{{ $item->remarks }}* @elseif($item->status === 'Provided') This item has been approved and assigned. @elseif($item->status === 'Completed') This service has been Provided and completed. @else No remarks provided. @endif |
</x-mail::table>
@endforeach


You can view the full request details and history by clicking the button below.

<x-mail::button :url="route('requests.show', $request->id)" color="primary">
View Full Request
</x-mail::button>

Thank you for your understanding.

Regards,<br>
{{ config('app.name') }}
</x-mail::message>