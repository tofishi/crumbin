@extends('frontend.layout.app')

@section('content')
<section class="text-center" style="padding:160px 0;">
  <div class="container">
    <img src="{{ asset('frontend/images/success.svg') }}" width="120" alt="Success">
    <h3 class="mt-4">Order #{{ $order->id }} Placed Successfully!</h3>
    <p class="text-muted mb-4">Thank you, {{ $order->name }}. We’ve sent a confirmation email to {{ $order->email }}.</p>
    <h5 class="mb-4">Total Paid: ₹{{ number_format($order->total, 2) }}</h5>
    <a href="{{ url('/') }}" class="btn btn-dark px-4 py-2 rounded-pill">Continue Shopping</a>
  </div>
</section>
@endsection
