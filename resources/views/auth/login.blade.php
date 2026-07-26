@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-5 col-lg-4">

        {{-- Brand --}}
        <div class="text-center mb-4">
            <div class="mb-2">
                <i class="bi bi-globe-americas text-primary" style="font-size:2.5rem;"></i>
            </div>
            <h2 class="fw-bold text-primary">{{ __('auth.title') }}</h2>
            <p class="text-muted small">{{ __('auth.subtitle') }}</p>
        </div>

        {{-- Register success flash --}}
        @if(session('register_success'))
        <div class="alert alert-success border-0 shadow-sm mb-3 d-flex align-items-center gap-2 py-2 px-3"
             style="border-radius:10px;font-size:.875rem;">
            <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
            <span>{{ session('register_success') }}</span>
        </div>
        @endif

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

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">{{ __('auth.email') }}</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email"
                               value="{{ old('email') }}" required autofocus
                               placeholder="name@example.com">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold small">{{ __('auth.password') }}</label>
                        <input type="password" class="form-control form-control-lg" id="password"
                               name="password" required placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('auth.sign_in') }}
                    </button>
                </form>

                {{-- Register link --}}
                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted small mb-0">
                        {{ __('auth.no_account') }}
                        <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-none">
                            {{ __('auth.register_link') }}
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
