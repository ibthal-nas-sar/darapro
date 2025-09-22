```blade
@extends('layouts.app')

@section('title', __('messages.reset_password_new'))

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
        background: url('/assets/images/background.jpg') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        position: relative;
        overflow: hidden;
        direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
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

    .reset-wrapper {
        min-height: 80vh;
        display: grid;
        place-items: center;
        position: relative;
        z-index: 1;
        padding: 10px;
        padding-top: 50px;
        box-sizing: border-box;
    }

    .reset-container {
        max-width: 600px;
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

    .reset-header {
        margin-bottom: 20px;
    }

    .reset-header h2 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.6rem;
        margin: 0;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        background-color: #fff;
        font-size: 0.9rem;
        padding: 10px;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 5px rgba(46, 134, 171, 0.3);
    }

    .form-label {
        color: var(--text-color);
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 0.9rem;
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

    .text-danger {
        font-size: 0.85rem;
        margin-top: 5px;
    }

    .btn-primary {
        background-color: var(--primary-color);
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: 100%;
    }

    .btn-primary:hover {
        background-color: #236B8E;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    .btn-secondary {
        background-color: var(--secondary-color);
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-secondary:hover {
        background-color: #D97E01;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }

    @media (max-width: 576px) {
        .reset-wrapper {
            padding-top: 40px;
        }

        .reset-container {
            padding: 15px;
            margin: 5px;
        }

        .reset-header h2 {
            font-size: 1.3rem;
        }

        .btn-primary, .btn-secondary {
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        .form-control {
            font-size: 0.8rem;
            padding: 8px;
        }
    }
</style>

<div class="reset-wrapper">
    <div class="reset-container">
        <div class="reset-header">
            <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}" style="height: 100px; margin-bottom: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            <h2 data-translate="reset_password_new">{{ __('messages.reset_password_new') }}</h2>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert" data-translate="errors">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('password.reset') }}" {{ app()->getLocale() === 'ar' ? 'dir="rtl"' : 'dir="ltr"' }}>
            @csrf

            <div class="mb-3">
                <label class="form-label" data-translate="new_password">{{ __('messages.new_password') }}</label>
                <input type="password" name="password" class="form-control"
                       required minlength="6">
                @error('password')
                    <span class="text-danger d-block" data-translate="password_error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" data-translate="confirm_password">{{ __('messages.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control"
                       required minlength="6">
                @error('password_confirmation')
                    <span class="text-danger d-block" data-translate="password_confirmation_error">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" data-translate="update_password">
                    <i class="bi bi-key"></i> {{ __('messages.update_password') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');
        const inputs = document.querySelectorAll('.form-control');
        const button = document.querySelector('.btn-primary');

        // Update text alignment and direction on language change
        document.addEventListener('contentUpdated', function() {
            const isRtl = document.documentElement.dir === 'rtl';
            if (form) {
                form.dir = isRtl ? 'rtl' : 'ltr';
            }
            inputs.forEach(input => {
                input.style.textAlign = isRtl ? 'right' : 'left';
            });
            document.querySelector('.btn-secondary').style.cssText = isRtl ? 'left: 15px; right: auto;' : 'right: 15px; left: auto;';
        });

        // Translation object for JS
        window.translations = {
            reset_password_new: "{{ __('messages.reset_password_new') }}",
            new_password: "{{ __('messages.new_password') }}",
            new_password_placeholder: "{{ __('messages.new_password_placeholder') }}",
            confirm_password: "{{ __('messages.confirm_password') }}",
            confirm_password_placeholder: "{{ __('messages.confirm_password_placeholder') }}",
            update_password: "{{ __('messages.update_password') }}",
            errors: "{{ __('messages.errors') }}",
            close: "{{ __('messages.close') }}",
            home: "{{ __('messages.home') }}",
            app_title: "{{ __('messages.app_title') }}"
        };
    });
</script>
@endsection
