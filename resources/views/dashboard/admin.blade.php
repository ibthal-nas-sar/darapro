@extends('layouts.app')

@section('title', __('messages.admin_control_panel'))

@section('styles')
    <style>
        /* General container */
        .admin-dashboard {
            margin: 60px auto 30px; /* Ensure content is below navbar */
            max-width: 1200px;
            padding-right: 260px; /* Account for sidebar width (RTL) */
            padding-left: 20px; /* Small padding for LTR */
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

        /* Stat cards */
        .stat-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card .icon {
            font-size: 2.5rem;
            color: #2E86AB;
            margin-bottom: 15px;
        }
        .stat-card .count {
            font-size: 1.8rem;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 10px;
        }
        .stat-card .title {
            font-size: 1rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* User role badges */
        .user-role {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }
        .role-User, .role-مستخدم { background-color: #6c757d; color: white; }
        .role-Admin, .role-أدمن { background-color: #2E86AB; color: white; }
        .role-غير-محدد { background-color: #dc3545; color: white; }

        /* Form inputs and buttons */
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2E86AB;
            box-shadow: 0 0 5px rgba(46, 134, 171, 0.3);
        }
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

        /* Search placeholder text */
        .search-hint {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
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
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .badge {
            padding: 0.25em 0.6em;
            font-size: 0.85rem;
        }
        .badge.bg-success { background-color: #28a745; }
        .badge.bg-warning { background-color: #ffc107; }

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
                margin: 50px auto 20px; /* Adjust for smaller navbar */
                padding-right: 20px; /* No sidebar on mobile */
                padding-left: 20px;
            }
            .stat-card {
                padding: 15px;
            }
            .stat-card .icon {
                font-size: 2rem;
            }
            .stat-card .count {
                font-size: 1.5rem;
            }
            .btn-primary, .btn-outline-primary, .btn-outline-danger {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
            .form-control, .form-select {
                font-size: 0.9rem;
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
    <!-- قسم الإحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <i class="bi bi-people icon"></i>
                    <div class="count">{{ $totalUsers }}</div>
                    <div class="title" data-translate="total_users">{{ __('messages.total_users') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <i class="bi bi-person-check icon"></i>
                    <div class="count">{{ $activeUsers }}</div>
                    <div class="title" data-translate="active_users">{{ __('messages.active_users') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <i class="bi bi-file-earmark-text icon"></i>
                    <div class="count">{{ $totalReports }}</div>
                    <div class="title" data-translate="total_reports">{{ __('messages.total_reports') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- قسم البحث والتصفية -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-primary">
            <h6 class="mb-0" data-translate="search_filter">{{ __('messages.search_filter') }}</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.admin') }}" class="search-form">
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

    <!-- قسم جدول المستخدمين -->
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

            <div class="mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0" data-translate="showing_results"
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
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('.search-form').addEventListener('submit', function(e) {
            e.preventDefault();
            let searchValue = document.querySelector('input[name="search"]').value;
            let sortBy = document.querySelector('select[name="sort_by"]').value;
            let rows = document.querySelector('input[name="rows"]').value;

            fetch(`/dashboard/admin?search=${encodeURIComponent(searchValue)}&sort_by=${encodeURIComponent(sortBy)}&rows=${rows}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');

                // تحديث الجدول
                let newTable = doc.querySelector('#usersTable').innerHTML;
                document.getElementById('usersTable').innerHTML = newTable;

                // تحديث صفحة الترقيم
                let newPagination = doc.querySelector('.pagination')?.outerHTML;
                let paginationContainer = document.querySelector('.pagination');
                if (paginationContainer) paginationContainer.outerHTML = newPagination || '';

                // تحديث النصوص المترجمة
                document.querySelectorAll('[data-translate]').forEach(element => {
                    const key = element.getAttribute('data-translate');
                    if (window.translations[key]) {
                        element.textContent = window.translations[key].replace(':from', element.getAttribute('data-from') || '')
                                                                   .replace(':to', element.getAttribute('data-to') || '')
                                                                   .replace(':total', element.getAttribute('data-total') || '');
                    }
                });

                // إعادة ربط أحداث الحذف
                bindDeleteForms();

                // حدث مخصص بعد التحديث
                document.dispatchEvent(new Event('contentUpdated'));
            })
            .catch(error => console.error('{{ __("messages.error") }}:', error));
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

        document.addEventListener('DOMContentLoaded', function () {
            const userDropdown = document.querySelector('.user-dropdown #userDropdown');
            if (userDropdown) {
                userDropdown.addEventListener('click', function (e) {
                    e.preventDefault();
                    const dropdown = new bootstrap.Dropdown(userDropdown);
                    dropdown.toggle();
                });
            }
            // ربط أحداث الحذف عند تحميل الصفحة
            bindDeleteForms();
        });

        document.addEventListener('contentUpdated', function () {
            const userDropdown = document.querySelector('.user-dropdown #userDropdown');
            if (userDropdown) {
                userDropdown.addEventListener('click', function (e) {
                    e.preventDefault();
                    const dropdown = new bootstrap.Dropdown(userDropdown);
                    dropdown.toggle();
                });
            }
            // إعادة ربط أحداث الحذف بعد تحديث المحتوى
            bindDeleteForms();
        });

        window.translations = {
            admin_control_panel: "{{ __('messages.admin_control_panel') }}",
            total_users: "{{ __('messages.total_users') }}",
            active_users: "{{ __('messages.active_users') }}",
            total_reports: "{{ __('messages.total_reports') }}",
            search_filter: "{{ __('messages.search_filter') }}",
            search_placeholder: "{{ __('messages.search_placeholder') }}",
            sort_name_asc: "{{ __('messages.sort_name_asc') }}",
            sort_name_desc: "{{ __('messages.sort_name_desc') }}",
            sort_id_asc: "{{ __('messages.sort_id_asc') }}",
            sort_id_desc: "{{ __('messages.sort_id_desc') }}",
            sort_phone_asc: "{{ __('messages.sort_phone_asc') }}",
            sort_phone_desc: "{{ __('messages.sort_phone_desc') }}",
            search: "{{ __('messages.search') }}",
            manage_users: "{{ __('messages.manage_users') }}",
            number: "{{ __('messages.number') }}",
            full_name: "{{ __('messages.full_name') }}",
            id_number: "{{ __('messages.id_number') }}",
            role: "{{ __('messages.role') }}",
            role_user: "{{ __('messages.role_user') }}",
            role_admin: "{{ __('messages.role_admin') }}",
            role_unknown: "{{ __('messages.role_unknown') }}",
            status: "{{ __('messages.status') }}",
            active: "{{ __('messages.active') }}",
            inactive: "{{ __('messages.inactive') }}",
            actions: "{{ __('messages.actions') }}",
            view: "{{ __('messages.view') }}",
            edit: "{{ __('messages.edit') }}",
            delete: "{{ __('messages.delete') }}",
            confirm_delete: "{{ __('messages.confirm_delete') }}",
            no_data: "{{ __('messages.no_data') }}",
            showing_results: "{{ __('messages.showing_results', ['from' => ':from', 'to' => ':to', 'total' => ':total']) }}",
            previous: "{{ __('messages.previous') }}",
            next: "{{ __('messages.next') }}",
            error: "{{ __('messages.error') }}",
            page_navigation: "{{ __('messages.page_navigation') }}"
        };
    </script>
@endsection
