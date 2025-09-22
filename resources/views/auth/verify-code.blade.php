
@extends('layouts.app')

@section('title', __('messages.verify_code'))

@section('content')
<style>
    :root {
        --primary-color: #2E86AB;
        --secondary-color: #F18F01;
        --background-color: #F5F7FA;
        --card-bg: rgba(255, 255, 255, 0.95);
        --shadow-color: rgba(0, 0, 0, 0.1);
        --text-color: #2C3E50;
        --error-color: #E74C3C;
        --success-color: #27AE60;
        --info-color: #3498DB;
    }

    body {
        font-family: 'Tajawal', sans-serif;
        background: url('/assets/images/login22.png') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        position: relative;
        overflow: hidden;
    }

    body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        z-index: 0;
    }

    .verify-wrapper {
        min-height: 80vh; /* Reduced from 100vh to center content better */
        display: grid;
        place-items: center;
        position: relative;
        z-index: 1;
        padding: 10px;
        padding-top: 50px; /* Reduced from 80px to reduce top spacing */
        box-sizing: border-box;
    }

    .verify-container {
        max-width: 500px;
        width: 100%;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--shadow-color);
        background-color: var(--card-bg);
        backdrop-filter: blur(5px);
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .verify-header {
        margin-bottom: 20px;
    }

    .verify-header img {
        height: 100px;
        margin-bottom: 15px;
        transition: transform 0.3s ease;
    }

    .verify-header img:hover {
        transform: scale(1.05);
    }

    .verify-header h2 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.6rem;
        margin: 0;
    }

    .form-control {
        padding: 10px 12px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 8px rgba(46, 134, 171, 0.4);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: var(--error-color);
    }

    .invalid-feedback {
        color: var(--error-color);
        font-size: 0.85rem;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        display: none;
    }

    .form-control.is-invalid ~ .invalid-feedback {
        display: block;
    }

    .btn-submit {
        background-color: var(--primary-color);
        color: white;
        width: 100%;
        padding: 12px;
        font-size: 1.1rem;
        border-radius: 10px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        background-color: #236B8E;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    .btn-home {
        background-color: var(--secondary-color);
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        position: absolute;
        top: 15px;
        {{ app()->getLocale() === 'ar' ? 'left: 15px' : 'right: 15px' }};
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-home:hover {
        background-color: #D97E01;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    .btn-back {
        background-color: #6c757d;
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    .btn-debug {
        background-color: var(--primary-color);
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-debug:hover {
        background-color: #236B8E;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.9rem;
        animation: slideIn 0.3s ease-in-out;
    }

    .alert-info {
        background-color: var(--info-color);
        color: white;
    }

    .alert-danger {
        background-color: var(--error-color);
        color: white;
    }

    .alert-success {
        background-color: var(--success-color);
        color: white;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX({{ app()->getLocale() === 'ar' ? '-15px' : '15px' }}); }
        to { opacity: 1; transform: translateX(0); }
    }

    .verify-footer {
        margin-top: 20px;
        font-size: 0.9rem;
        color: #666;
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .verify-footer a {
        color: var(--secondary-color);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .verify-footer a:hover {
        color: #D97E01;
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .verify-wrapper {
            padding-top: 40px; /* Reduced for mobile */
        }

        .verify-container {
            padding: 15px;
            margin: 5px;
        }

        .verify-header img {
            height: 70px;
        }

        .verify-header h2 {
            font-size: 1.3rem;
        }

        .btn-submit, .btn-home, .btn-back, .btn-debug {
            font-size: 0.9rem;
            padding: 8px;
        }

        .btn-home {
            top: 10px;
            {{ app()->getLocale() === 'ar' ? 'left: 10px' : 'right: 10px' }};
        }
    }
</style>

<div class="verify-wrapper">
    <div class="verify-container">
        <a href="{{ route('home') }}" class="btn-home" aria-label="{{ __('messages.home') }}">
            <i class="bi bi-house-door"></i> <span data-translate="home">{{ __('messages.home') }}</span>
        </a>
        <div class="verify-header">
            <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}">
            <h2 data-translate="verify_code">{{ __('messages.verify_code') }}</h2>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="alert">
                {{ __(session('status')) }}
            </div>
        @endif

        <div class="alert alert-info" role="alert">
            <i class="bi bi-mobile-alt"></i> <span data-translate="code_sent_to">{{ __('messages.code_sent_to') }} {{ $maskedPhone }}</span>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ __($error) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.verify') }}" id="verifyForm" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="code" class="form-label" data-translate="verification_code">{{ __('messages.verification_code') }}</label>
                <input type="text" name="code" id="code" class="form-control"
                       required
                       maxlength="6"
                       inputmode="numeric">
                <small class="form-text text-muted" data-translate="code_hint">{{ __('messages.code_hint') }}</small>
                <div class="invalid-feedback" data-translate="code_validation">{{ __('messages.code_validation') }}</div>
                @error('code')
                    <span class="text-danger d-block mt-1">{{ __($message) }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-check"></i> <span data-translate="verify_code_button">{{ __('messages.verify_code_button') }}</span>
            </button>

            <div class="verify-footer">
                <a href="{{ route('password.forgot') }}" class="btn-back" data-translate="back">
                    <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back') }}
                </a>
                @if(app()->environment('local', 'development'))
                    <a href="{{ route('password.debug') }}" class="btn-debug" data-translate="view_debug_codes">
                        {{ __('messages.view_debug_codes') }}
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const verifyForm = document.getElementById('verifyForm');
        const codeInput = document.querySelector('input[name="code"]');

        // Real-time input cleaning
        codeInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
            codeInput.classList.remove('is-invalid');
        });

        // Custom form validation
        verifyForm.addEventListener('submit', function(e) {
            const codeValue = codeInput.value.trim();
            if (!/^\d{6}$/.test(codeValue)) {
                e.preventDefault();
                codeInput.classList.add('is-invalid');
                return false;
            } else {
                codeInput.classList.remove('is-invalid');
            }
        });

        // Update text alignment on language change
        document.addEventListener('contentUpdated', function() {
            codeInput.style.textAlign = document.documentElement.dir === 'rtl' ? 'right' : 'left';
            verifyForm.dir = document.documentElement.dir;
            document.querySelector('.btn-home').style.cssText = document.documentElement.dir === 'rtl' ? 'left: 15px; right: auto;' : 'right: 15px; left: auto;';
        });

        // Translation object for JS
        window.translations = {
            verify_code: "{{ __('messages.verify_code') }}",
            code_sent_to: "{{ __('messages.code_sent_to') }}",
            verification_code: "{{ __('messages.verification_code') }}",
            code_placeholder: "{{ __('messages.code_placeholder') }}",
            code_hint: "{{ __('messages.code_hint') }}",
            code_validation: "{{ __('messages.code_validation') }}",
            verify_code_button: "{{ __('messages.verify_code_button') }}",
            back: "{{ __('messages.back') }}",
            view_debug_codes: "{{ __('messages.view_debug_codes') }}",
            home: "{{ __('messages.home') }}"
        };
    });
</script>
@endsection
