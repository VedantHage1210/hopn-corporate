Thank you for contacting HOPn!
===============================

Hi {{ $leadData['name'] ?? 'there' }},

@php $base = trim(explode(':', $formType)[0]); @endphp
We have received your {{ ucwords(str_replace('-', ' ', $base)) }} submission.

@if($base === 'contact')
One of our team members will get back to you within 1–2 business days.
@elseif($base === 'proposal')
Our team will review your requirements and prepare a tailored response within 2–3 business days.
@elseif($base === 'partner-inquiry')
Our partnerships team will reach out to you shortly.
@elseif($base === 'training-application' || $base === 'service-application' || $base === 'startup-application' || $base === 'research-collaboration' || $base === 'project-brief')
We will review your application and contact you soon with next steps.
@else
We will be in touch soon.
@endif

If you have urgent questions, please email us at {{ config('mail.from.address') }}.

Visit us: {{ config('app.url') }}

© {{ date('Y') }} HOPn. All rights reserved.
