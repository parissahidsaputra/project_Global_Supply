@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-5 col-lg-4">

        {{-- Brand --}}
        <div class="text-center mb-4">
            <div class="mb-2">
                <i class="bi bi-globe-americas text-primary" style="font-size:2.5rem;"></i>
            </div>
            <h2 class="fw-bold text-primary">{{ __('auth.register_title') }}</h2>
            <p class="text-muted small">{{ __('auth.register_subtitle') }}</p>
        </div>

        <div class="card shadow-sm border-0 p-4" style="border-radius:16px;">
            <div class="card-body p-1">

                @if ($errors->any())
                <div class="alert alert-danger border-0 mb-3" style="border-radius:10px;">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">
                            {{ __('auth.name') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               id="name" name="name"
                               value="{{ old('name') }}"
                               required autofocus
                               placeholder="{{ __('auth.name_placeholder') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">
                            {{ __('auth.email') }} <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               id="email" name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="name@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">
                            {{ __('auth.password') }} <span class="text-danger">*</span>
                        </label>
                        <input type="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               id="password" name="password"
                               required
                               placeholder="••••••••"
                               autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted small mt-1">
                            <i class="bi bi-info-circle me-1"></i>Minimum 8 characters.
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">
                            {{ __('auth.confirm_password') }} <span class="text-danger">*</span>
                        </label>
                        <input type="password"
                               class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                               id="password_confirmation" name="password_confirmation"
                               required
                               placeholder="••••••••"
                               autocomplete="new-password">
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>{{ __('auth.register_btn') }}
                    </button>
                </form>

                {{-- Back to login --}}
                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted small mb-0">
                        {{ __('auth.already_account') }}
                        <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-none">
                            {{ __('auth.sign_in_link') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>

        {{-- Language switcher --}}
        <div class="text-center mt-3">
            <a href="{{ route('language.switch', 'en') }}"
               class="text-muted text-decoration-none me-3 small {{ app()->getLocale() === 'en' ? 'fw-bold text-primary' : '' }}">
                🇬🇧 English
            </a>
            <a href="{{ route('language.switch', 'id') }}"
               class="text-muted text-decoration-none small {{ app()->getLocale() === 'id' ? 'fw-bold text-primary' : '' }}">
                🇮🇩 Indonesia
            </a>
        </div>

    </div>
</div>
@endsection
