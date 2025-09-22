@extends('layouts.app')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DARA - {{ __('messages.login') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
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
            background: url('/assets/images/gaza.png') no-repeat center center fixed;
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

        .login-wrapper {
            min-height: 100vh;
            display: grid;
            place-items: center;
            position: relative;
            z-index: 1;
            padding: 10px;
            padding-top: 80px;
            box-sizing: border-box;
        }

        .login-container {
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

        .login-header {
            margin-bottom: 20px;
        }

        .login-header img {
            height: 100px;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .login-header img:hover {
            transform: scale(1.05);
        }

        .login-header h2 {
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

        .btn-login {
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

        .btn-login:hover {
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

        .role-selector {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .role-btn {
            padding: 12px 25px;
            border-radius: 10px;
            background: #eee;
            color: var(--text-color);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            user-select: none;
            border: 2px solid transparent;
        }

        .role-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 10px rgba(46, 134, 171, 0.4);
        }

        .role-btn:hover:not(.active) {
            background: #ddd;
            border-color: #ccc;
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

        .form-check {
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-check-label {
            font-size: 0.95rem;
            color: var(--text-color);
        }

        .login-footer {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #666;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .login-footer a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #D97E01;
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .login-wrapper {
                padding-top: 60px;
            }

            .login-container {
                padding: 15px;
                margin: 5px;
            }

            .login-header img {
                height: 70px;
            }

            .login-header h2 {
                font-size: 1.3rem;
            }

            .btn-login, .btn-home {
                font-size: 0.9rem;
                padding: 8px;
            }

            .role-btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            .btn-home {
                top: 10px;
                {{ app()->getLocale() === 'ar' ? 'left: 10px' : 'right: 10px' }};
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <a href="{{ route('home') }}" class="btn-home" aria-label="{{ __('messages.home') }}">
                <i class="bi bi-house-door"></i> <span data-translate="home">{{ __('messages.home') }}</span>
            </a>
            <div class="login-header">
                <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}">
                <h2 data-translate="damage_assessment_system">{{ __('messages.damage_assessment_system') }}</h2>
            </div>

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ __(session('error')) }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ __(session('success')) }}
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

            <div class="role-selector" role="tablist" aria-label="{{ __('messages.role_selection') }}">
                <div class="role-btn active" data-role="user" role="tab" aria-selected="true" tabindex="0" data-translate="user">{{ __('messages.user') }}</div>
                <div class="role-btn" data-role="admin" role="tab" aria-selected="false" tabindex="0" data-translate="admin">{{ __('messages.admin') }}</div>
            </div>

            <form method="POST" action="{{ route('login') }}" id="loginForm" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                @csrf

                <input type="hidden" name="role" id="selectedRole" value="user">

                <div class="mb-3">
                    <label for="id_number" class="form-label" data-translate="id_number">{{ __('messages.id_number') }}</label>
                    <input type="text" class="form-control" id="id_number" name="id_number"
                           required
                           aria-describedby="id_number_help"
                           value="{{ old('id_number') }}"
                           inputmode="text">
                    <small id="id_number_help" class="form-text text-muted" data-translate="id_number_instruction">{{ __('messages.id_number_instruction') }}</small>
                    @error('id_number')
                        <span class="text-danger d-block mt-1">{{ __($message) }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label" data-translate="password">{{ __('messages.password') }}</label>
                    <input type="password" class="form-control" id="password" name="password"
                           required
                           aria-describedby="password_help">
                    <small id="password_help" class="form-text text-muted" data-translate="password_instruction">{{ __('messages.password_instruction') }}</small>
                    @error('password')
                        <span class="text-danger d-block mt-1">{{ __($message) }}</span>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember" data-translate="remember_me">{{ __('messages.remember_me') }}</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> <span data-translate="login">{{ __('messages.login') }}</span>
                </button>

                <div class="login-footer">
                    <a href="{{ route('password.forgot') }}" data-translate="forgot_password">{{ __('messages.forgot_password') }}</a>
                    <span>|</span>
                    <a href="{{ route('register') }}" data-translate="register">{{ __('messages.register') }}</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleButtons = document.querySelectorAll('.role-btn');
            const selectedRoleInput = document.getElementById('selectedRole');

            // Role button handling
            roleButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // إزالة النشاط من جميع الأزرار
                    roleButtons.forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });

                    // تفعيل الزر المحدد فقط
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');

                    // تحديث قيمة الدور في الحقل المخفي
                    selectedRoleInput.value = this.dataset.role;
                });

                btn.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.click();
                    }
                });
            });
        });
    </script>
</body>
</html>
