<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Closed - {{ $restaurant->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .closed-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            max-width: 480px;
            width: 100%;
        }
        .icon-box {
            font-size: 50px;
            color: #ff5e14;
            margin-bottom: 15px;
        }
        .btn-home {
            background-color: #ff5e14;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover {
            background-color: #e44d0d;
            color: white;
        }
        .reason-box {
            background: #fff8f3;
            border: 1px solid #ffe0cc;
            border-radius: 10px;
            padding: 14px 16px;
            text-align: left;
        }
    </style>
</head>
<body>
@php
    $fromLabel = $restaurant->closed_from
        ? \Carbon\Carbon::parse($restaurant->closed_from)->format('l, d M Y')
        : null;
    $untilLabel = $restaurant->off_until
        ? \Carbon\Carbon::parse($restaurant->off_until)->format('l, d M Y')
        : null;
@endphp

<div class="container text-center">
    <div class="closed-card mx-auto">
        <div class="icon-box">
            <i class="fas fa-store-alt-slash"></i>
        </div>
        
        <h2 class="fw-bold text-dark">We are Closed</h2>
        <h5 class="text-muted mb-4">{{ $restaurant->name }}</h5>

        @if($restaurant->close_reason)
            <div class="reason-box mb-3">
                <div class="small text-muted fw-bold mb-1"><i class="fas fa-info-circle me-1"></i> Reason</div>
                <div class="text-dark">{{ $restaurant->close_reason }}</div>
            </div>
        @endif

        @if($fromLabel || $untilLabel)
            <div class="alert alert-light border mb-4 text-start">
                @if($fromLabel && $untilLabel)
                    <p class="mb-1"><strong>Closed period:</strong></p>
                    <p class="mb-0">{{ $fromLabel }} <span class="text-muted">to</span> {{ $untilLabel }}</p>
                @elseif($untilLabel)
                    <p class="mb-1">We are not accepting orders until:</p>
                    <p class="mb-0 text-primary fw-bold">{{ $untilLabel }}</p>
                @elseif($fromLabel)
                    <p class="mb-0">Closed from: <strong>{{ $fromLabel }}</strong></p>
                @endif

                @if(isset($daysLeft) && $daysLeft > 0)
                    <small class="text-muted d-block mt-2">{{ $daysLeft }} day(s) remaining</small>
                @endif
            </div>
        @elseif(!empty($restaurant->close_reason))
            <div class="alert alert-light border mb-4">
                <p class="mb-0 text-danger">Temporarily closed. Please check back later.</p>
            </div>
        @else
            <div class="alert alert-light border mb-4">
                <p class="mb-0 text-danger">The restaurant is temporarily closed for maintenance.</p>
            </div>
        @endif

        <p class="small text-secondary mb-4">Please check back later or contact us for more information.</p>
        
        <div class="d-grid gap-2">
            <a href="/" class="btn-home">Go to Website</a>
            <a href="javascript:history.back()" class="btn btn-link text-decoration-none text-muted">Go Back</a>
        </div>
        
        <div class="mt-4">
            @if($restaurant->facebook_social_link)
                <a href="{{ $restaurant->facebook_social_link }}" class="text-secondary mx-2"><i class="fab fa-facebook"></i></a>
            @endif
            @if($restaurant->instagram_social_link)
                <a href="{{ $restaurant->instagram_social_link }}" class="text-secondary mx-2"><i class="fab fa-instagram"></i></a>
            @endif
        </div>
    </div>
</div>

</body>
</html>
