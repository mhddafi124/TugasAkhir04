@extends('layouts.main')

@section('title', 'Login')

@section('content')
<div class="card">
  <h2>Login</h2>
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
  </form>

  @if(session('error'))
      <p style="color:red">{{ session('error') }}</p>
  @endif
</div>
@endsection
