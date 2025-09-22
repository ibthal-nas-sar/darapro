@extends('layouts.app')

@section('title', __('messages.profile'))

@section('styles')
    <style>
        /* General background and font settings */
        body {
            background-color: #f8f9fa;
            font-family: 'Tajawal', sans-serif;
            direction: ltr;
        }

        /* Gradient for headers */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #2E86AB, #4ECDC4);
            color: white;
            border-radius: 8px 8px 0 0;
            padding: 1.5rem;
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Information item styling */
        .detail-item {
            margin-bottom: 1.25rem;
        }

        .detail-label {
            font-weight: 600;
            color: #34495e;
            margin-bottom: 0.5rem;
            display: block;
        }

        .detail-value {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.1rem;
            color: #2c3e50;
        }

        /* Edit button */
        .edit-btn {
            background: none;
            border: none;
            color: #2E86AB;
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .edit-btn:hover {
            color: #4ECDC4;
        }

        /* Input fields */
        .form-control {
            border-radius: 6px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            display: none;
        }

        .form-control:focus {
            border-color: #2E86AB;
            box-shadow: 0 0 5px rgba(46, 134, 171, 0.3);
        }

        /* Fix visibility */
        .detail-value span {
            display: flex !important;
        }

        .form-control.active {
            display: block !important;
        }

        /* Save changes button */
        .btn-primary {
            background-color: #2E86AB;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #4ECDC4;
        }

        /* Alerts styling */
        .alert {
            border-radius: 6px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Table styling */
        .table {
            text-align: left;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f3f5;
        }

        /* Password input group */
        .password-input-group {
            position: relative;
        }

        .password-input-group .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #2E86AB;
            font-size: 1.1rem;
        }

        .password-input-group input {
            padding-right: 40px;
        }

        /* Password strength bar */
        .password-strength {
            height: 6px;
            border-radius: 3px;
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        .strength-weak { width: 25%; background-color: #dc3545; }
        .strength-medium { width: 50%; background-color: #ffc107; }
        .strength-strong { width: 75%; background-color: #28a745; }
        .strength-very-strong { width: 100%; background-color: #17a2b8; }

        /* Responsive design */
        @media (max-width: 768px) {
            .detail-value {
                font-size: 1rem;
            }

            .btn-primary {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .card {
                margin-bottom: 1rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Personal Information Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-gradient-primary">
                        <h5 class="mb-0" data-translate="personal_information">{{ __('messages.personal_information') }}</h5>
                    </div>
                    <div class="card-body">
                        <form id="personalInfoForm" method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')
                            <!-- ID Number -->
                            <div class="detail-item">
                                <span class="detail-label" data-translate="id_number">{{ __('messages.id_number') }}</span>
                                <div class="detail-value">
                                    <span id="idNumberDisplay">{{ $user->id_number ?? '803655455' }}</span>
                                </div>
                            </div>
                            <!-- Full Name -->
                            <div class="detail-item">
                                <span class="detail-label" data-translate="full_name">{{ __('messages.full_name') }}</span>
                                <div class="detail-value">
                                    <span id="fullNameDisplay">{{ $user->full_name ?? 'Mohammad Nasser Salim Dababish' }}</span>
                                    <button type="button" class="edit-btn" data-field="fullName"><i class="bi bi-pencil-fill"></i></button>
                                </div>
                                <input type="text" class="form-control mt-2" id="fullNameInput" name="full_name" value="{{ $user->full_name ?? 'Mohammad Nasser Salim Dababish' }}">
                            </div>
                            <!-- Phone Number -->
                            <div class="detail-item">
                                <span class="detail-label" data-translate="phone_number">{{ __('messages.phone_number') }}</span>
                                <div class="detail-value">
                                    <span id="phoneDisplay">{{ $user->phone_number ?? '597114112' }}</span>
                                    <button type="button" class="edit-btn" data-field="phone"><i class="bi bi-pencil-fill"></i></button>
                                </div>
                                <input type="tel" class="form-control mt-2" id="phoneInput" name="phone_number" value="{{ $user->phone_number ?? '597114112' }}" pattern="[0-9]{9}" maxlength="9">
                            </div>
                            <!-- Location -->
                            <div class="detail-item">
                                <span class="detail-label" data-translate="location">{{ __('messages.location') }}</span>
                                <div class="detail-value">
                                    <span id="locationDisplay">{{ $user->location ?? 'Zaytoun' }}</span>
                                    <button type="button" class="edit-btn" data-field="location"><i class="bi bi-pencil-fill"></i></button>
                                </div>
                                <input type="text" class="form-control mt-2" id="locationInput" name="location" value="{{ $user->location ?? 'Zaytoun' }}">
                            </div>
                            <!-- Save Changes Button -->
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary" data-translate="save_changes">{{ __('messages.save_changes') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Change Password Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-gradient-primary">
                        <h5 class="mb-0" data-translate="change_password">{{ __('messages.change_password') }}</h5>
                    </div>
                    <div class="card-body">
                        <form id="passwordForm" method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PATCH')
                            <!-- Current Password -->
                            <div class="mb-3 password-input-group">
                                <label for="currentPassword" class="form-label" data-translate="current_password">{{ __('messages.current_password') }}</label>
                                <input type="password" class="form-control" id="currentPassword" name="current_password" required>
                                <i class="bi bi-eye-slash toggle-password" onclick="togglePassword('currentPassword', this)"></i>
                            </div>
                            <!-- New Password -->
                            <div class="mb-3 password-input-group">
                                <label for="newPassword" class="form-label" data-translate="new_password">{{ __('messages.new_password') }}</label>
                                <input type="password" class="form-control" id="newPassword" name="new_password" required minlength="8">
                                <i class="bi bi-eye-slash toggle-password" onclick="togglePassword('newPassword', this)"></i>
                                <div class="password-strength mt-1" id="passwordStrength"></div>
                            </div>
                            <!-- Confirm New Password -->
                            <div class="mb-3 password-input-group">
                                <label for="confirmPassword" class="form-label" data-translate="confirm_password">{{ __('messages.confirm_password') }}</label>
                                <input type="password" class="form-control" id="confirmPassword" name="new_password_confirmation" required>
                                <i class="bi bi-eye-slash toggle-password" onclick="togglePassword('confirmPassword', this)"></i>
                            </div>
                            <!-- Submit Button -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary" data-translate="change_password">{{ __('messages.change_password') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Recent Activities Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-gradient-primary">
                        <h5 class="mb-0" data-translate="recent_activities">{{ __('messages.recent_activities') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($activities && count($activities) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th data-translate="icon">{{ __('messages.icon') }}</th>
                                            <th data-translate="activity">{{ __('messages.activity') }}</th>
                                            <th data-translate="time">{{ __('messages.time') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($activities as $activity)
                                            <tr>
                                                <td>
                                                    <i class="bi {{ $activity['icon'] ?? 'bi-question-circle' }}" style="color: #2E86AB; font-size: 1.5rem;"></i>
                                                </td>
                                                <td data-translate="{{ $activity['translation_key'] }}">
                                                    {{ __("messages.{$activity['translation_key']}", $activity['params']) }}
                                                    @if(isset($activity['params']['comment']) && $activity['translation_key'] != 'action_request_rejected')
                                                        <br><small class="text-muted">{{ $activity['params']['comment'] }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $activity['time'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center" data-translate="no_recent_activities">{{ __('messages.no_recent_activities') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        // Toggle password visibility
        function togglePassword(fieldId, icon) {
            const input = document.getElementById(fieldId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }

        // Enable editing for a field
        function enableEditing(field) {
            console.log('Enabling editing for field:', field);
            const display = document.getElementById(field + 'Display');
            const input = document.getElementById(field + 'Input');
            const editBtn = document.querySelector(`button[data-field="${field}"]`);

            // Check if all elements exist
            if (!display || !input || !editBtn) {
                console.error('Element missing for field:', field, {
                    display: !!display,
                    input: !!input,
                    editBtn: !!editBtn
                });
                return;
            }

            // Reset all fields to default state
            document.querySelectorAll('.detail-value span').forEach(span => {
                span.style.display = 'flex';
            });
            document.querySelectorAll('.form-control:not([id*="Password"])').forEach(inp => {
                inp.style.display = 'none';
                inp.classList.remove('active');
            });
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.style.display = 'inline-block';
            });

            // Enable editing for the selected field
            display.style.display = 'none';
            input.style.display = 'block';
            input.classList.add('active');
            editBtn.style.display = 'none';
            input.focus();
            console.log('Editing enabled for:', field);
        }

        // Initialize event listeners
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM fully loaded, initializing profile page');

            // Edit buttons
            const editButtons = document.querySelectorAll('.edit-btn');
            if (editButtons.length === 0) {
                console.error('No edit buttons found');
            }
            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const field = this.getAttribute('data-field');
                    console.log('Edit button clicked for:', field, 'Button:', this);
                    setTimeout(() => enableEditing(field), 0);
                });
            });

            // Validate personal info form
            const personalInfoForm = document.getElementById('personalInfoForm');
            if (personalInfoForm) {
                personalInfoForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const phoneInput = document.getElementById('phoneInput');
                    if (phoneInput.classList.contains('active') && phoneInput.value.length !== 9) {
                        alert(window.translations.phone_number_length_error || '{{ __('messages.phone_number_length_error') }}');
                        return;
                    }
                    console.log('Submitting personal info form with values:', {
                        full_name: document.getElementById('fullNameInput').value,
                        phone_number: document.getElementById('phoneInput').value,
                        location: document.getElementById('locationInput').value
                    });
                    this.submit();
                });
            } else {
                console.error('Personal info form not found');
            }

            // Validate password form
            const passwordForm = document.getElementById('passwordForm');
            if (passwordForm) {
                passwordForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const currentPassword = document.getElementById('currentPassword').value;
                    const newPassword = document.getElementById('newPassword').value;
                    const confirmPassword = document.getElementById('confirmPassword').value;

                    if (newPassword !== confirmPassword) {
                        alert(window.translations.password_mismatch || '{{ __('messages.password_mismatch') }}');
                        return;
                    }
                    if (newPassword.length < 8) {
                        alert(window.translations.password_length_error || '{{ __('messages.password_length_error') }}');
                        return;
                    }
                    if (currentPassword === newPassword) {
                        alert(window.translations.password_same_as_current || '{{ __('messages.password_same_as_current') }}');
                        return;
                    }
                    console.log('Submitting password form');
                    this.submit();
                });
            } else {
                console.error('Password form not found');
            }

            // Update password strength
            const newPasswordInput = document.getElementById('newPassword');
            if (newPasswordInput) {
                newPasswordInput.addEventListener('input', function() {
                    const strength = calculatePasswordStrength(this.value);
                    const strengthBar = document.getElementById('passwordStrength');
                    if (strengthBar) {
                        strengthBar.className = 'password-strength';
                        strengthBar.classList.add(strength);
                    } else {
                        console.error('Password strength bar not found');
                    }
                });
            } else {
                console.error('New password input not found');
            }

            // Language change handler
            let translations = window.translations || {};

            document.addEventListener('languageChanged', function(e) {
                translations = e.detail.translations || translations;
                document.querySelectorAll('[data-translate]').forEach(element => {
                    const key = element.getAttribute('data-translate');
                    if (translations[key]) {
                        element.textContent = translations[key];
                    }
                });
                document.body.style.direction = e.detail.locale === 'ar' ? 'rtl' : 'ltr';

                // Update table text alignment
                document.querySelectorAll('.table').forEach(table => {
                    table.style.textAlign = e.detail.locale === 'ar' ? 'right' : 'left';
                });

                // Update password toggle icon position
                document.querySelectorAll('.password-input-group .toggle-password').forEach(icon => {
                    icon.style.right = e.detail.locale === 'ar' ? '' : '12px';
                    icon.style.left = e.detail.locale === 'ar' ? '12px' : '';
                });
                document.querySelectorAll('.password-input-group input').forEach(input => {
                    input.style.paddingRight = e.detail.locale === 'ar' ? '' : '40px';
                    input.style.paddingLeft = e.detail.locale === 'ar' ? '40px' : '';
                });
            });

            // Trigger initial translation update to ensure correct display
            const initialLocale = '{{ app()->getLocale() }}';
            if (window.translations && Object.keys(window.translations).length > 0) {
                document.querySelectorAll('[data-translate]').forEach(element => {
                    const key = element.getAttribute('data-translate');
                    if (window.translations[key]) {
                        element.textContent = window.translations[key];
                    }
                });
            }
        });

        // Calculate password strength
        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[!@#$%^&*]/.test(password)) strength++;
            if (strength <= 1) return 'strength-weak';
            if (strength === 2) return 'strength-medium';
            if (strength === 3) return 'strength-strong';
            return 'strength-very-strong';
        }
    </script>
@endsection
