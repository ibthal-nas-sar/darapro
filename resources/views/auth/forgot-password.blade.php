@extends('layouts.app')

@section('title', __('messages.reset_password'))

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
    }

    body {
        font-family: 'Tajawal', sans-serif;
        background: url('/assets/images/gaza2.png') no-repeat center center fixed;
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

    .forgot-wrapper {
        min-height: 100vh;
        display: grid;
        place-items: center;
        position: relative;
        z-index: 1;
        padding: 10px;
        padding-top: 80px;
        box-sizing: border-box;
    }

    .forgot-container {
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

    .forgot-header {
        margin-bottom: 20px;
    }

    .forgot-header img {
        height: 100px;
        margin-bottom: 15px;
        transition: transform 0.3s ease;
    }

    .forgot-header img:hover {
        transform: scale(1.05);
    }

    .forgot-header h2 {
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

    .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.9rem;
        animation: slideIn 0.3s ease-in-out;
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

    .forgot-footer {
        margin-top: 20px;
        font-size: 0.9rem;
        color: #666;
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .forgot-footer a {
        color: var(--secondary-color);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .forgot-footer a:hover {
        color: #D97E01;
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .forgot-wrapper {
            padding-top: 60px;
        }

        .forgot-container {
            padding: 15px;
            margin: 5px;
        }

        .forgot-header img {
            height: 70px;
        }

        .forgot-header h2 {
            font-size: 1.3rem;
        }

        .btn-submit, .btn-home {
            font-size: 0.9rem;
            padding: 8px;
        }

        .btn-home {
            top: 10px;
            {{ app()->getLocale() === 'ar' ? 'left: 10px' : 'right: 10px' }};
        }
    }
</style>

<div class="forgot-wrapper">
    <div class="forgot-container">
        <div class="forgot-header">
            <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}">
            <h2 data-translate="reset_password">{{ __('messages.reset_password') }}</h2>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="alert">
                {{ __(session('status')) }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ __($error) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.sendSms') }}" id="forgotForm" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            @csrf

            <div class="mb-3">
                <label for="phone_number" class="form-label" data-translate="phone_number">{{ __('messages.phone_number') }}</label>
                <input type="tel" name="phone_number" id="phone_number" class="form-control"
                       pattern="[0-9]{9}"
                       required
                       value="{{ old('phone_number') }}"
                       maxlength="9"
                       inputmode="numeric">
                <small class="form-text text-muted" data-translate="phone_hint">{{ __('messages.phone_hint') }}</small>
                @error('phone_number')
                    <span class="text-danger d-block mt-1">{{ __($message) }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-paper-plane"></i> <span data-translate="send_verification_code">{{ __('messages.send_verification_code') }}</span>
            </button>

            <div class="forgot-footer">
                <a href="{{ route('login') }}" data-translate="back_to_login">{{ __('messages.back_to_login') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const forgotForm = document.getElementById('forgotForm');
        const phoneInput = document.querySelector('input[name="phone_number"]');

        phoneInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 9) {
                this.value = this.value.slice(0, 9);
            }
        });

        forgotForm.addEventListener('submit', function(e) {
            const phoneValue = phoneInput.value.trim();
            if (!/^\d{9}$/.test(phoneValue)) {
                e.preventDefault();
                alert('{{ __('messages.invalid_phone_alert') }}');
                return false;
            }
        });

        // Update text alignment on language change
        document.addEventListener('contentUpdated', function() {
            phoneInput.style.textAlign = document.documentElement.dir === 'rtl' ? 'right' : 'left';
            forgotForm.dir = document.documentElement.dir;
            document.querySelector('.btn-home').style.cssText = document.documentElement.dir === 'rtl' ? 'left: 15px; right: auto;' : 'right: 15px; left: auto;';
        });

        // Translation object for JS
        window.translations = {
            reset_password: "{{ __('messages.reset_password') }}",
            phone_number: "{{ __('messages.phone_number') }}",
            phone_placeholder: "{{ __('messages.phone_placeholder') }}",
            phone_hint: "{{ __('messages.phone_hint') }}",
            send_verification_code: "{{ __('messages.send_verification_code') }}",
            invalid_phone_alert: "{{ __('messages.invalid_phone_alert') }}",
            back_to_login: "{{ __('messages.back_to_login') }}",
            home: "{{ __('messages.home') }}"
        };
    });
</script>
@endsection
