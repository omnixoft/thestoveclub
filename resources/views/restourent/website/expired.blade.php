<div id="expiredOverlay" style="
position:fixed;
top:0;
left:0;
right:0;
bottom:0;
background:rgba(0,0,0,.85);
z-index:99999;
display:flex;
justify-content:center;
align-items:center;
">
  <div style="
  background:white;
  max-width:420px;
  padding:25px;
  border-radius:14px;   
  text-align:center;
  ">
    <h2>Website Temporarily Closed</h2>
    <p>This website is temporarily unavailable.</p>
    <p><b>Reason:</b> Subscription expired</p>
  </div>
</div>
<div id="expiredOverlay" style="
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.95); /* Modern Dark Navy background */
    backdrop-filter: blur(8px); /* Blur effect for professional look */
    z-index: 999999;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    font-family: 'Segoe UI', Roboto, sans-serif;
">
    <div style="
        background: white;
        width: 100%;
        max-width: 450px;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(0,0,0,0.05);
    ">
        <div style="
            width: 80px;
            height: 80px;
            background: #FEF2F2;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
        ">
            <svg style="width: 40px; height: 40px; color: #DC2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>

        <h2 style="color: #111827; margin: 0 0 10px; font-size: 24px; font-weight: 700;">
          Website Temporarily Closed
        </h2>
        
        <p style="color: #4B5563; font-size: 16px; line-height: 1.5; margin-bottom: 25px;">
            {{-- This website's services are currently offline. Please contact the administrator to renew the subscription. --}}
        </p>
{{-- 
        <div style="
            background: #F9FAFB;
            padding: 12px;
            border-radius: 10px;
            display: inline-block;
            width: 100%;
            box-sizing: border-box;
            border: 1px dashed #D1D5DB;
            margin-bottom: 30px;
        ">
            <span style="color: #6B7280; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                Reason: Subscription Expired
            </span>
        </div> --}}

        <a href="mailto:support@example.com" style="
            display: block;
            background: #2563EB;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: background 0.3s;
        ">
            Contact Support
        </a>
    </div>
</div>