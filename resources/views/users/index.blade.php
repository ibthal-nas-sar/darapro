@extends('layouts.app')

@section('title', __('messages.manage_users'))

@section('styles')
    <style>
        /* General background and font settings */
        .admin-dashboard {
            margin: 60px auto 30px; /* Ensure content appears below navbar */
            max-width: 1200px;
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

        /* User role badges */
        .user-role {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }

        .role-مستخدم { background-color: #6c757d; color: white; }
        .role-أدمن { background-color: #2E86AB; color: white; }
        .role-غير-محدد { background-color: #dc3545; color: white; }

        /* Status badges */
        .badge.bg-success {
            background-color: #28a745 !important;
        }

        .badge.bg-warning {
            background-color: #ffc107 !important;
        }

        /* Action buttons */
        .action-buttons .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            border-radius: 6px;
            margin-right: 5px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .btn-outline-primary {
            color: #2E86AB;
            border-color: #2E86AB;
        }

        .btn-outline-primary:hover {
            background-color: #2E86AB;
            color: white;
        }

        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        /* Primary button for actions */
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

        /* Form inputs */
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2E86AB;
            box-shadow: 0 0 5px rgba(46, 134, 171, 0.3);
        }

        /* Search hint */
        .search-hint {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.25rem;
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

        /* Pagination */
        .pagination.pagination-sm .page-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            border-radius: 6px;
            color: #2E86AB;
        }

        .pagination.pagination-sm .page-item.disabled .page-link {
            color: #6c757d;
        }

        .pagination.pagination-sm .page-item.active .page-link {
            background-color: #2E86AB;
            border-color: #2E86AB;
            color: white;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .admin-dashboard {
                margin: 50px auto 20px; /* Adjust for smaller navbar height */
            }

            .action-buttons .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .btn-primary {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .card {
                margin-bottom: 1rem;
            }

            .pagination.pagination-sm .page-link {
                padding: 0.3rem 0.6rem;
                font-size: 0.8rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="admin-dashboard container-fluid py-4">
    <!-- Success and Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="alert-success">
            {{ __('messages.success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alert-error">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
        </div>
    @endif

    <!-- Management Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 data-translate="manage_users">{{ __('messages.manage_users') }}</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editRoleModal" data-translate="edit_role">
            {{ __('messages.edit_role') }}
        </button>
    </div>

    <!-- Search and Filter Section -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-primary">
            <h6 class="mb-0" data-translate="search_filter">{{ __('messages.search_filter') }}</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('users.index') }}" class="search-form">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                               value="{{ request('search') }}">
                        <div class="search-hint" data-translate="search_placeholder">{{ __('messages.search_placeholder') }}</div>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="full_name|asc" {{ request('sort_by') == 'full_name|asc' ? 'selected' : '' }} data-translate="sort_name_asc">{{ __('messages.sort_name_asc') }}</option>
                            <option value="full_name|desc" {{ request('sort_by') == 'full_name|desc' ? 'selected' : '' }} data-translate="sort_name_desc">{{ __('messages.sort_name_desc') }}</option>
                            <option value="id_number|asc" {{ request('sort_by') == 'id_number|asc' ? 'selected' : '' }} data-translate="sort_id_asc">{{ __('messages.sort_id_asc') }}</option>
                            <option value="id_number|desc" {{ request('sort_by') == 'id_number|desc' ? 'selected' : '' }} data-translate="sort_id_desc">{{ __('messages.sort_id_desc') }}</option>
                            <option value="phone_number|asc" {{ request('sort_by') == 'phone_number|asc' ? 'selected' : '' }} data-translate="sort_phone_asc">{{ __('messages.sort_phone_asc') }}</option>
                            <option value="phone_number|desc" {{ request('sort_by') == 'phone_number|desc' ? 'selected' : '' }} data-translate="sort_phone_desc">{{ __('messages.sort_phone_desc') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="rows" class="form-control" value="{{ request('rows', 10) }}" min="1" max="100">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" data-translate="search">{{ __('messages.search') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-gradient-primary">
            <h4 class="mb-0" data-translate="manage_users">{{ __('messages.manage_users') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th data-translate="number">{{ __('messages.number') }}</th>
                            <th data-translate="full_name">{{ __('messages.full_name') }}</th>
                            <th data-translate="id_number">{{ __('messages.id_number') }}</th>
                            <th data-translate="role">{{ __('messages.role') }}</th>
                            <th data-translate="status">{{ __('messages.status') }}</th>
                            <th data-translate="actions">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody id="usersTable">
                        @forelse($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td>{{ $user->full_name }}</td>
                                <td>{{ $user->id_number }}</td>
                                <td>
                                    <span class="user-role role-{{ $user->role->role_name == 'User' ? 'مستخدم' : ($user->role->role_name == 'Admin' ? 'أدمن' : __('messages.role_unknown')) }}"
                                          data-translate="{{ $user->role->role_name == 'User' ? 'role_user' : ($user->role->role_name == 'Admin' ? 'role_admin' : 'role_unknown') }}">
                                        {{ match ($user->role->role_name ?? 'Unknown') {
                                            'User' => __('messages.role_user'),
                                            'Admin' => __('messages.role_admin'),
                                            default => __('messages.role_unknown'),
                                        } }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->updated_at->diffInDays(now()) < 7 ? 'bg-success' : 'bg-warning' }}"
                                          data-translate="{{ $user->updated_at->diffInDays(now()) < 7 ? 'active' : 'inactive' }}">
                                        {{ $user->updated_at->diffInDays(now()) < 7 ? __('messages.active') : __('messages.inactive') }}
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    <a href="{{ route('users.show', ['user' => $user->user_id, 'redirect' => url()->full()]) }}"
                                       class="btn btn-outline-primary btn-sm" data-translate="view">{{ __('messages.view') }}</a>
                                    <a href="{{ route('users.edit', $user->user_id) }}"
                                       class="btn btn-outline-primary btn-sm" data-translate="edit">{{ __('messages.edit') }}</a>
                                    <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" style="display:inline;" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" data-translate="delete">{{ __('messages.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4" data-translate="no_data">{{ __('messages.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0" id="showing-results" data-translate="showing_results"
                           data-from="{{ $users->firstItem() }}"
                           data-to="{{ $users->lastItem() }}"
                           data-total="{{ $users->total() }}">
                            {{ __('messages.showing_results', [
                                'from' => $users->firstItem(),
                                'to' => $users->lastItem(),
                                'total' => $users->total()
                            ]) }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="{{ __('messages.page_navigation') }}">
                            <ul class="pagination pagination-sm justify-content-end">
                                @if ($users->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link" data-translate="previous">{{ __('messages.previous') }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users->previousPageUrl() }}" rel="prev" data-translate="previous">{{ __('messages.previous') }}</a>
                                    </li>
                                @endif
                                @if ($users->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users->nextPageUrl() }}" rel="next" data-translate="next">{{ __('messages.next') }}</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link" data-translate="next">{{ __('messages.next') }}</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary">
                    <h5 class="modal-title" id="editRoleModalLabel" data-translate="edit_role">{{ __('messages.edit_role') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.close') }}"></button>
                </div>
                <div class="modal-body">
                    <form id="editRoleForm" method="POST" action="{{ route('users.update-role') }}" class="needs-validation" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="user_identifier" class="form-label" data-translate="user_identifier">
                                {{ __('messages.user_identifier') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('user_identifier') is-invalid @enderror"
                                   id="user_identifier" name="user_identifier" value="{{ old('user_identifier') }}" required>
                            @error('user_identifier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="role_id" class="form-label" data-translate="role">
                                {{ __('messages.role') }} <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                                <option value="" data-translate="choose_role">{{ __('messages.choose_role') }}</option>
                                <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }} data-translate="role_user">{{ __('messages.role_user') }}</option>
                                <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }} data-translate="role_admin">{{ __('messages.role_admin') }}</option>
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-translate="cancel">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-primary" data-translate="save_changes">{{ __('messages.save_changes') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });

            // دالة لربط أحداث نماذج الحذف
            function bindDeleteForms() {
                document.querySelectorAll('.delete-form').forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        if (confirm('{{ __("messages.confirm_delete") }}')) {
                            form.submit();
                        }
                    });
                });
            }

            // Language change function to handle text and select options
            window.changeLanguage = function(lang) {
                // Handle regular elements with data-translate
                document.querySelectorAll('[data-translate]').forEach(element => {
                    const key = element.getAttribute('data-translate');
                    if (key === 'showing_results') {
                        // Handle showing_results with dynamic placeholders
                        const from = element.getAttribute('data-from') || ':from';
                        const to = element.getAttribute('data-to') || ':to';
                        const total = element.getAttribute('data-total') || ':total';
                        let translation = window.translations[key] || '';
                        translation = translation.replace(':from', from)
                                                .replace(':to', to)
                                                .replace(':total', total);
                        element.textContent = translation;
                    } else if (element.tagName === 'OPTION') {
                        // Handle <option> elements in select dropdowns
                        element.textContent = window.translations[key] || element.textContent;
                    } else {
                        // Handle other elements (e.g., spans, buttons, labels)
                        element.textContent = window.translations[key] || element.textContent;
                    }
                });
                // Update HTML lang attribute
                document.documentElement.lang = lang;
                // Update direction for Arabic
                document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
            };

            // ربط أحداث الحذف عند تحميل الصفحة
            document.addEventListener('DOMContentLoaded', function() {
                bindDeleteForms();
            });

            // Initialize translations
            window.translations = {
                manage_users: "{{ __('messages.manage_users') }}",
                search: "{{ __('messages.search') }}",
                search_placeholder: "{{ __('messages.search_placeholder') }}",
                search_filter: "{{ __('messages.search_filter') }}",
                full_name: "{{ __('messages.full_name') }}",
                id_number: "{{ __('messages.id_number') }}",
                role: "{{ __('messages.role') }}",
                status: "{{ __('messages.status') }}",
                actions: "{{ __('messages.actions') }}",
                view: "{{ __('messages.view') }}",
                edit: "{{ __('messages.edit') }}",
                delete: "{{ __('messages.delete') }}",
                confirm_delete: "{{ __('messages.confirm_delete') }}",
                no_data: "{{ __('messages.no_data') }}",
                success: "{{ __('messages.success') }}",
                error: "{{ __('messages.error') }}",
                sort_name_asc: "{{ __('messages.sort_name_asc') }}",
                sort_name_desc: "{{ __('messages.sort_name_desc') }}",
                sort_id_asc: "{{ __('messages.sort_id_asc') }}",
                sort_id_desc: "{{ __('messages.sort_id_desc') }}",
                sort_phone_asc: "{{ __('messages.sort_phone_asc') }}",
                sort_phone_desc: "{{ __('messages.sort_phone_desc') }}",
                role_user: "{{ __('messages.role_user') }}",
                role_admin: "{{ __('messages.role_admin') }}",
                role_unknown: "{{ __('messages.role_unknown') }}",
                active: "{{ __('messages.active') }}",
                inactive: "{{ __('messages.inactive') }}",
                edit_role: "{{ __('messages.edit_role') }}",
                user_identifier: "{{ __('messages.user_identifier') }}",
                choose_role: "{{ __('messages.choose_role') }}",
                cancel: "{{ __('messages.cancel') }}",
                save_changes: "{{ __('messages.save_changes') }}",
                showing_results: "{{ __('messages.showing_results', ['from' => ':from', 'to' => ':to', 'total' => ':total']) }}",
                previous: "{{ __('messages.previous') }}",
                next: "{{ __('messages.next') }}",
                number: "{{ __('messages.number') }}",
                close: "{{ __('messages.close') }}",
                page_navigation: "{{ __('messages.page_navigation') }}"
            };
        })();
    </script>
@endsection
