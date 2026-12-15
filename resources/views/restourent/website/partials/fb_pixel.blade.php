@php
    $fbPixelId = trim((string) (
        config('services.facebook.pixel_id') ?: ($restaurant->integration?->fb_pixel_id ?? '')
    ));
@endphp
@if($fbPixelId !== '')
<!-- Meta Pixel -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '{{ $fbPixelId }}');
var pageViewEventId = window.crypto && typeof window.crypto.randomUUID === 'function'
    ? window.crypto.randomUUID()
    : 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (character) {
        var random = Math.random() * 16 | 0;
        return (character === 'x' ? random : (random & 0x3 | 0x8)).toString(16);
    });
fbq('track', 'PageView', {}, { eventID: pageViewEventId });

window.trackFbEvent = function (eventName, params, eventId) {
    if (typeof fbq === 'function') {
        if (eventId) {
            fbq('track', eventName, params || {}, { eventID: eventId });
        } else {
            fbq('track', eventName, params || {});
        }
    }
};

fetch('{{ route('meta.pageview') }}', {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
    },
    body: JSON.stringify({
        event_id: pageViewEventId,
        event_source_url: window.location.href
    })
}).then(function (response) {
    if (!response.ok) {
        console.error('Meta CAPI PageView failed with status ' + response.status);
    }
}).catch(function (error) {
    console.error('Meta CAPI PageView request failed.', error);
});
</script>
<noscript>
    <img height="1" width="1" style="display:none"
         src="https://www.facebook.com/tr?id={{ $fbPixelId }}&ev=PageView&noscript=1" alt="" />
</noscript>
@endif
