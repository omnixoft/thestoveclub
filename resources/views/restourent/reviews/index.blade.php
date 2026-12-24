@extends('layouts.admin_new')

@section('title', 'Reviews')
@section('page-title', 'Reviews')
@section('page-subtitle', 'Customer feedback & ratings')

@section('content')
<div class="page-head">
  <div><h2>Customer Reviews</h2><p>Toggle visibility or remove reviews sent from the app after delivery.</p></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Customer</th><th>Rating</th><th>Comment</th><th>Visible</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($reviews as $rev)
          <tr>
            <td><strong>{{ $rev->customer_name ?? $rev->name ?? 'Guest' }}</strong><br><small class="muted">{{ $rev->created_at?->format('d M Y') }}</small></td>
            <td><span class="badge b-plain">{{ $rev->rating ?? 5 }} / 5 ★</span></td>
            <td>{{ $rev->comment ?? $rev->review_comment ?? '—' }}</td>
            <td>
              <label class="switch">
                <input type="checkbox" @checked(($rev->is_visible ?? 1) == 1) onchange="toggleReview({{ $rev->id }})">
                <span class="tr"></span>
              </label>
            </td>
            <td><button type="button" class="btn btn-ghost btn-sm" style="color:var(--red)" onclick="adminDelete('{{ route('reviews.delete', $rev->id) }}', 'Delete this review?')">Delete</button></td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">No reviews yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $reviews->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
window.toggleReview = function(id){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  $.post("{{ url('reviews/toggle') }}/" + id, { _token: csrf }, function(){ toast('Review visibility updated'); });
};
</script>
@endpush
