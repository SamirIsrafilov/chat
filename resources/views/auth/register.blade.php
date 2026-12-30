@extends('layouts.app')

@section('title', 'Qeydiyyat')

@section('content')
<div class="panel auth-box">
    <h1 class="h4 mb-4">Yeni hesab yaradın</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="name">Ad</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="50" autocomplete="name"
                   class="form-control @error('name') is-invalid @enderror" required autofocus>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Parol</label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror" aria-describedby="password-help" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text" id="password-help">Ən azı 8 simvol</div>
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Parolu təkrarlayın</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Qeydiyyatdan keç</button>
    </form>

    <p class="mt-4 mb-0 text-center">Hesabınız var? <a href="{{ route('login') }}">Daxil olun</a></p>
</div>
@endsection