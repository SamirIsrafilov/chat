@extends('layouts.app')

@section('title', 'Giriş')

@section('content')
<div class="panel auth-box">
    <h1 class="h4 mb-4">Hesabınıza daxil olun</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Parol</label>
            <input type="password" id="password" name="password" autocomplete="current-password" class="form-control" required>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Məni xatırla</label>
        </div>

        <button class="btn btn-primary w-100">Daxil ol</button>
    </form>

    <p class="mt-4 mb-0 text-center">Hesabınız yoxdur? <a href="{{ route('register') }}">Qeydiyyatdan keçin</a></p>
</div>
@endsection