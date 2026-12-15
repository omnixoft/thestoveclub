@extends('layouts.app')

@section('content')
<style>
    .item-badge { background: #f8f9fa; border: 1px solid #e9ecef; color: #333; padding: 4px 8px; border-radius: 4px; display: inline-block; margin: 2px; font-size: 11px; }
    .review-text { font-style: italic; color: #555; border-left: 3px solid #ddd; padding-left: 10px; }
    .star-active { color: #ffc107; }
    .star-inactive { color: #e4e4e4; }
    .table thead th { background: #fdfdfd; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header border-0 bg-white py-3">
                        <h4 class="card-title fw-bold">Customer Feedbacks</h4>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-responsive-md table-hover text-center">
                                <thead>
                                    <tr>
                                        <th class="text-start">Order & Items</th>
                                        <th>Customer</th>
                                        <th>Rating</th>
                                        <th class="text-start">Comment</th>
                                        <th>Visibility</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reviews as $review)
                                    <tr>
                                        <td class="text-start" style="width: 300px;">
                                            <div class="mb-2">
                                                <span class="badge badge-outline-primary small">#{{ $review->order->unique_order_id ?? $review->order_id }}</span>
                                                <small class="text-muted ms-2">{{ $review->created_at->format('d M, Y') }}</small>
                                            </div>
                                            <div class="d-flex flex-wrap">
                                                @if($review->order && $review->order->items)
                                                    @foreach($review->order->items as $item)
                                                        <div class="item-badge">
                                                            <strong>{{ $item->quantity }}x</strong> {{ $item->item_name_snapshot }}
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $review->customer_name }}</div>
                                            <div class="small text-muted"><i class="fa fa-phone me-1"></i>{{ $review->customer_phone }}</div>
                                        </td>
                                        <td>
                                            <div class="fs-18">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa fa-star {{ $i <= $review->rating ? 'star-active' : 'star-inactive' }}"></i>
                                                @endfor
                                            </div>
                                            <small class="text-muted fw-bold">({{ $review->rating }}/5)</small>
                                        </td>
                                        <td class="text-start" style="min-width: 200px;">
                                            @if($review->comment)
                                                <div class="review-text">"{{ $review->comment }}"</div>
                                            @else
                                                <span class="text-muted small">No written feedback</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="form-check form-switch d-inline-block">
                                                <input class="form-check-input toggle-visibility" type="checkbox" 
                                                    data-id="{{ $review->id }}" {{ $review->is_visible ? 'checked' : '' }}
                                                    style="cursor: pointer;">
                                            </div>
                                            <div class="small {{ $review->is_visible ? 'text-success' : 'text-danger' }}">
                                                {{ $review->is_visible ? 'Public' : 'Hidden' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="javascript:void(0)"
                                                   class="btn btn-danger btn-sm shadow-sm"
                                                   data-url="{{ route('reviews.delete', $review->id) }}"
                                                   data-msg="Are you sure? This review will be permanently removed."
                                                   data-method="GET" 
                                                   onclick="logoutAndDeleteFunction(this)">
                                                   <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function () {
    // Professional Toggle using Switch
    $('.toggle-visibility').on('change', function () {
        let id = $(this).data('id');
        let url = "{{ url('reviews/toggle') }}/" + id;
        
        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                // Toast notification (agar sweetalert use kar rahe hain)
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Status Updated',
                    showConfirmButton: false,
                    timer: 1500
                });
                setTimeout(() => { location.reload(); }, 1000);
            }
        });
    });
});
</script>
@endsection