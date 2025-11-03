@component('mail::message')
# Investment Status Update

Dear {{ $investment->investor->name }},

Your investment in the **{{ $investment->plan->name }}** plan has been:

@component('mail::panel')
**Status:** {{ strtoupper($investment->status) }}
@endcomponent

**Investment Amount:** ₹{{ number_format($investment->amount, 2) }}  
**Date:** {{ $investment->invested_at }}

@if($investment->status == 'approved')
We are pleased to inform you that your investment has been successfully approved.
@else
Unfortunately, your investment request was not approved at this time.
@endif

If you have any questions, feel free to contact us.

Thanks,  
**Adrizaa United Pvt Ltd**  
@endcomponent
