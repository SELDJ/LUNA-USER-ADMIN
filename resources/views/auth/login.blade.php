@extends('layouts.app')

@section('title', 'Login - Luna Coffee')
@section('body_class', 'login-page')

@section('content')
<div class="login-wrapper">
  <div class="login-card">
    <div class="login-logo" aria-hidden="true">
      <div class="logo-circle">
        <span class="logo-moon"></span>
        <span class="logo-title">LUNA</span>
        <span class="logo-sub">COFFEE</span>
        <span class="logo-mountains"></span>
        <span class="logo-est">EST 2000</span>
      </div>
    </div>

    <h1 class="login-heading">Welcome to Luna Coffee!</h1>
    <p class="login-subheading">Please login to your account securely</p>

    @if ($errors->any())
      <div class="alert alert-error" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('status'))
      <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form class="login-form" action="{{ route('login.submit') }}" method="POST" novalidate>
      @csrf
      <div class="form-group">
        <label for="username">
          <i class="fa-regular fa-user"></i> Username
        </label>
        <div class="input-wrap">
          <i class="fa-regular fa-user input-icon"></i>
          <input type="text" id="username" name="username" value="{{ old('username') }}"
            placeholder="Enter your username" autocomplete="username" required
            maxlength="50" pattern="[a-zA-Z0-9_]+">
        </div>
      </div>

      <div class="form-group">
        <label for="password">
          <i class="fa-solid fa-lock"></i> Password
        </label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock input-icon"></i>
          <input type="password" id="password" name="password"
            placeholder="Enter your password" autocomplete="current-password" required minlength="8">
          <button type="button" class="toggle-password" aria-label="Show password">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="form-row remember-row">
        <label class="checkbox-label">
          <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
          <span class="checkmark"></span>
          Remember me
        </label>
      </div>

      <button type="submit" class="btn btn-gradient btn-login">
        Login <i class="fa-solid fa-chevron-right"></i>
      </button>
    </form>

    <p class="login-footer">
      <a href="#" class="text-link" onclick="alert('Contact your administrator to reset your password.'); return false;">Forgot password?</a>
    </p>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/app.js') }}"></script>
@endpush
