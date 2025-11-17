@extends('frontend.layout.app')

@section('content')
<section style="padding:120px 0;">
  <div class="container">
    <h3>My Profile</h3>
    <div class="bg-white p-4 rounded-4 shadow mt-3">
      <p><strong>Name:</strong> {{ $user->name }}</p>
      <p><strong>Email:</strong> {{ $user->email }}</p>
      <p><strong>Member since:</strong> {{ $user->created_at->format('M Y') }}</p>
    </div>
  </div>
</section>
@endsection
