
@include('layouts.header')
@yield('content')
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    @if(session('toastr_error'))
        toastr.error("{{ session('toastr_error') }}");
    @endif
</script>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="orderToast" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <strong class="me-auto">🔔 Naya Order Aaya Hai!</strong>
                <p id="orderCountText" class="mb-0">Aapke paas naye orders hain.</p>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
    const notificationSound = new Audio("{{ asset('public/assets/sounds/order-alert.mp3') }}");
    notificationSound.preload = 'auto';
    notificationSound.volume = 1.0;

    let notificationAudioCtx = null;
    let notificationGain = null;

    try {
        notificationAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const source = notificationAudioCtx.createMediaElementSource(notificationSound);
        notificationGain = notificationAudioCtx.createGain();
        notificationGain.gain.value = 2.5;
        source.connect(notificationGain);
        notificationGain.connect(notificationAudioCtx.destination);
    } catch (e) {
        console.warn('Audio boost unavailable, using default volume.');
    }

    let lastProcessedOrderId = localStorage.getItem('last_order_id');
    let isInteracted = false;

    document.addEventListener('click', () => {
        isInteracted = true;
        if (notificationAudioCtx && notificationAudioCtx.state === 'suspended') {
            notificationAudioCtx.resume();
        }
    }, { once: true });

    function playFallbackBeep() {
        try {
            const ctx = notificationAudioCtx || new (window.AudioContext || window.webkitAudioContext)();
            if (ctx.state === 'suspended') ctx.resume();
            for (let i = 0; i < 4; i++) {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'square';
                osc.frequency.value = 920;
                gain.gain.value = 0.9;
                osc.connect(gain);
                gain.connect(ctx.destination);
                const start = ctx.currentTime + (i * 0.55);
                osc.start(start);
                osc.stop(start + 0.35);
                gain.gain.exponentialRampToValueAtTime(0.01, start + 0.35);
            }
        } catch (e) {}
    }

    function fetchNotifications() {
        fetch("{{ url('/api/restaurant/check-new-orders') }}?t=" + new Date().getTime())
            .then(response => response.json())
            .then(data => {
                if (data.count > 0 && data.orders.length > 0) {
                    let currentLatestId = data.orders[0].id;

                    if (String(currentLatestId) !== String(lastProcessedOrderId)) {
                        lastProcessedOrderId = currentLatestId;
                        localStorage.setItem('last_order_id', currentLatestId);

                        playNotificationSound();
                        showOrderToast(data.count);
                    }
                }
            })
            .catch(err => console.error('Sync Error:', err));
    }

    function playNotificationSound() {
        if (notificationAudioCtx && notificationAudioCtx.state === 'suspended') {
            notificationAudioCtx.resume();
        }

        let rings = 0;
        const maxRings = 4;
        const gapMs = 600;

        function ring() {
            notificationSound.volume = 1.0;
            notificationSound.currentTime = 0;
            const playPromise = notificationSound.play();

            if (playPromise !== undefined) {
                playPromise.catch(() => playFallbackBeep());
            }

            rings++;
            if (rings < maxRings) {
                setTimeout(ring, gapMs);
            }
        }

        ring();
    }

    function showOrderToast(count) {
        let toastEl = document.getElementById('orderToast');
        if (toastEl) {
            let toast = new bootstrap.Toast(toastEl, { autohide: false });
            document.getElementById('orderCountText').innerText = "Aapke paas " + count + " naye orders aaye hain!";
            toast.show();
        }
    }

    // Interval ko 3-5 seconds rakhein agar fast chahiye
    // 3000ms = 3 seconds. Ye server par thoda load dalega but notification fast ayega.
    setInterval(fetchNotifications, 5000); 
    
    // Initial call
    setTimeout(fetchNotifications, 1000);
</script>
@include('layouts.footer')
@yield('scripts')