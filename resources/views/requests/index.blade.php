@extends('layouts.app')

@section('title', __('messages.requests_status'))

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-translate="requests">{{ __('messages.requests') }}</h5>

            @if (auth()->check() && auth()->user()->role_id == 2)
                <div class="d-flex align-items-center gap-2">
                    <!-- Search Input -->
                    <input type="text" id="search-input" class="form-control form-control-sm w-auto" placeholder="{{ __('messages.search_placeholder') }}" style="max-width: 200px;">

                    <!-- Approve All Button -->
                    <form method="POST" action="{{ route('requests.approve-all') }}" class="mb-0 d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm" data-translate="approve_all"
                                onclick="return confirm('{{ __('messages.confirm_approve_all') }}')">
                            {{ __('messages.approve_all') }}
                        </button>
                    </form>

                    <!-- Clear All Button -->
                    <form id="clear-all-form" method="POST" action="{{ route('requests.clear-all') }}" class="mb-0 d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" data-translate="clear_all"
                                onclick="return clearAllRequests(event)">
                            {{ __('messages.clear_all') }}
                        </button>
                    </form>

                    <!-- Status Filter Dropdown -->
                    <form method="GET" action="{{ route('requests.index') }}" class="mb-0 d-inline">
                        <select name="status_filter" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            <option value="" data-translate="all_statuses">{{ __('messages.all_statuses') }}</option>
                            <option value="1" {{ request('status_filter') == '1' ? 'selected' : '' }} data-translate="pending">
                                {{ __('messages.pending') }}
                            </option>
                            <option value="2" {{ request('status_filter') == '2' ? 'selected' : '' }} data-translate="approved">
                                {{ __('messages.approved') }}
                            </option>
                            <option value="3" {{ request('status_filter') == '3' ? 'selected' : '' }} data-translate="rejected">
                                {{ __('messages.rejected') }}
                            </option>
                        </select>
                    </form>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="requests-table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th data-translate="request_id">{{ __('messages.request_id') }}</th>
                            <th data-translate="submission_date">{{ __('messages.submission_date') }}</th>
                            <th data-translate="full_name">{{ __('messages.full_name') }}</th>
                            <th data-translate="id_number">{{ __('messages.id_number') }}</th>
                            <th data-translate="phone_number">{{ __('messages.phone_number') }}</th>
                            <th data-translate="address">{{ __('messages.address') }}</th>
                            <th data-translate="sector_type">{{ __('messages.sector_type') }}</th>
                            <th data-translate="request_purpose">{{ __('messages.request_purpose') }}</th>
                            <th data-translate="status">{{ __('messages.status') }}</th>
                            <th data-translate="actions">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $index => $request)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $request->request_id }}</td>
                                <td>{{ $request->created_at->format('Y-m-d') }}</td>
                                <td>{{ $request->report->full_name ?? __('messages.not_available') }}</td>
                                <td>{{ $request->report->id_number ?? __('messages.not_available') }}</td>
                                <td>{{ $request->report->phone_number ?? __('messages.not_available') }}</td>
                                <td>{{ $request->report->address ?? __('messages.not_available') }}</td>
                                <td>{{ $request->sector_name ?? __('messages.not_available') }}</td>
                                <td>{{ $request->sector_type ?? __('messages.not_available') }}</td>
                                <td>
                                    @if ($request->status)
                                        <span class="badge bg-{{ $request->status->status_name === 'Approved' ? 'success' : ($request->status->status_name === 'Pending' ? 'warning' : 'danger') }}">
                                            {{ $request->status->status_name === 'Pending' ? __('messages.pending') : ($request->status->status_name === 'Approved' ? __('messages.approved') : __('messages.rejected')) }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('messages.not_available') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('requests.show', $request->request_id) }}" class="btn btn-outline-primary btn-sm" data-translate="view">
                                            {{ __('messages.view') }}
                                        </a>
                                        @if (auth()->check() && auth()->user()->role_id == 2)
                                            <a href="{{ route('requests.edit', $request->request_id) }}" class="btn btn-outline-secondary btn-sm" data-translate="edit_status">
                                                {{ __('messages.edit_status') }}
                                            </a>
                                        @endif
                                        <form action="{{ route('requests.destroy', $request->request_id) }}" method="POST" style="display:inline;"
                                              onsubmit="return confirm('{{ __('messages.confirm_delete_request', ['id' => $request->request_id]) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" data-translate="delete">
                                                {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted" data-translate="no_requests">
                                    {{ __('messages.no_requests') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Notifications Section -->
    <div id="notifications-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
        <!-- Notifications will be added here dynamically -->
    </div>
</div>

@if (auth()->check())
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function clearAllRequests(event) {
        event.preventDefault();
        if (confirm('{{ __('messages.confirm_clear_all') }}')) {
            $.ajax({
                url: $('#clear-all-form').attr('action'),
                type: 'POST',
                data: $('#clear-all-form').serialize(),
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $('#requests-table tbody').empty();
                        $('#requests-table tbody').append('<tr><td colspan="11" class="text-center text-muted" data-translate="no_requests">{{ __('messages.no_requests') }}</td></tr>');
                    } else {
                        alert('{{ __('messages.error_occurred') }}: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error Details:', { status: xhr.status, statusText: xhr.statusText, responseText: xhr.responseText });
                    alert('{{ __('messages.error_occurred') }}: ' + (xhr.responseJSON?.message || error));
                }
            });
        }
    }

    // Search functionality
    $(document).ready(function() {
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#requests-table tbody tr').filter(function() {
                var rowText = $(this).find('td:nth-child(2), td:nth-child(4), td:nth-child(5), td:nth-child(6), td:nth-child(7)').text().toLowerCase();
                $(this).toggle(rowText.indexOf(value) > -1);
            });
        });
    });
</script>
@endif
@endsection
