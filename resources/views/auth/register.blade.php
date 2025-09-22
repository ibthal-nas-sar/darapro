@extends('layouts.app')

@section('title', __('messages.create_account'))

@section('styles')
<style>
    body {
        background-color: #819fbd;
        font-family: 'Tajawal', sans-serif;
        direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
    }
    .register-container {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        background-color: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #2E86AB, #4ECDC4);
        color: white;
        border-radius: 8px 8px 0 0;
        padding: 1.5rem;
    }
    .card { border: none; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 1.5rem; }
    .card-body { padding: 1.5rem; }
    .form-control {
        padding: 12px 15px;
        margin-bottom: 15px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
    }
    .form-control:focus { border-color: #2E86AB; box-shadow: 0 0 5px rgba(46,134,171,0.3); }
    .btn-primary { background-color: #2E86AB; border: none; border-radius: 6px; padding: 10px; font-size: 1.1rem; transition: background-color 0.3s ease; }
    .btn-primary:hover { background-color: #4ECDC4; }
    .alert { border-radius: 6px; margin-bottom: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .password-toggle { position: absolute; {{ app()->getLocale() == 'ar' ? 'left:15px' : 'right:15px' }}; top:50%; transform:translateY(-50%); cursor:pointer; color:#6c757d; }
    .password-strength { height:5px; border-radius:5px; margin-top:5px; transition: all 0.3s ease; }
    .strength-weak { background-color:#dc3545; width:25%; }
    .strength-medium { background-color:#ffc107; width:50%; }
    .strength-strong { background-color:#28a745; width:100%; }
    @media (max-width:768px) {
        .register-container { padding:20px; }
        .btn-primary { padding:0.5rem 1rem; font-size:0.9rem; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-gradient-primary">
            <h2 data-translate="create_account">{{ __('messages.create_account') }}</h2>
            <p data-translate="system_title">{{ __('messages.system_title') }}</p>
        </div>
        <div class="card-body register-container">
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="full_name" class="form-label" data-translate="full_name">{{ __('messages.full_name') }} <span style="color:#DC3545">*</span></label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="id_number" class="form-label" data-translate="id_number">{{ __('messages.id_number') }} <span style="color:#DC3545">*</span></label>
                    <input type="text" class="form-control" id="id_number" name="id_number" value="{{ old('id_number') }}" required>
                </div>

                <div class="mb-3">
                    <label for="phone_number" class="form-label" data-translate="phone_number">{{ __('messages.phone_number') }} <span style="color:#DC3545">*</span></label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label" data-translate="location">{{ __('messages.location') }} <span style="color:#DC3545">*</span></label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location') }}" required>
                </div>

                <div class="mb-3">
                    <label for="family_members" class="form-label" data-translate="family_members">{{ __('messages.family_members') }}</label>
                    <input type="number" class="form-control" id="family_members" name="family_members" value="{{ old('family_members') }}" min="0">
                </div>

                <div class="mb-3 password-input-container">
                    <label for="password" class="form-label" data-translate="password">{{ __('messages.password') }} <span style="color:#DC3545">*</span></label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <span class="password-toggle" id="togglePassword"><i class="fas fa-eye"></i></span>
                    <div class="password-strength d-none" id="passwordStrength"></div>
                    <small class="text-muted" data-translate="password_hint">{{ __('messages.password_hint') }}</small>
                </div>

                <div class="mb-3 password-input-container">
                    <label for="password_confirmation" class="form-label" data-translate="confirm_password">{{ __('messages.confirm_password') }} <span style="color:#DC3545">*</span></label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    <span class="password-toggle" id="togglePasswordConfirm"><i class="fas fa-eye"></i></span>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary" data-translate="create_account_button">
                        <i class="bi bi-person-plus"></i> {{ __('messages.create_account_button') }}
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p>
                    <span data-translate="already_have_account">{{ __('messages.already_have_account') }}</span>
                    <a href="{{ route('login') }}" data-translate="login" style="color:#2E86AB">{{ __('messages.login') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    function setupPasswordToggle(toggleId, inputId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        toggle.addEventListener('click', function() {
            const icon = this.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        });
    }

    function setupPasswordStrength() {
        const passwordInput = document.getElementById('password');
        const strengthIndicator = document.getElementById('passwordStrength');
        passwordInput.addEventListener('input', function() {
            const pwd = this.value;
            strengthIndicator.className = 'password-strength';
            if (!pwd) { strengthIndicator.classList.add('d-none'); return; }
            strengthIndicator.classList.remove('d-none');
            const strong = /[A-Z]/.test(pwd) && /[a-z]/.test(pwd) && /\d/.test(pwd) && pwd.length>=8;
            const medium = (/[A-Z]/.test(pwd) || /[a-z]/.test(pwd)) && pwd.length>=6;
            strengthIndicator.classList.add(strong ? 'strength-strong' : medium ? 'strength-medium' : 'strength-weak');
        });
    }

    function setupPasswordValidation() {
        const form = document.getElementById('registerForm');
        form.addEventListener('submit', function(e) {
            if(document.getElementById('password').value !== document.getElementById('password_confirmation').value){
                e.preventDefault();
                alert('{{ __('messages.password_mismatch') }}');
            }
        });
    }

    setupPasswordToggle('togglePassword', 'password');
    setupPasswordToggle('togglePasswordConfirm', 'password_confirmation');
    setupPasswordStrength();
    setupPasswordValidation();

});
</script>
@endsection
