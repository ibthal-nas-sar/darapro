@extends('layouts.app')

@section('title', __('messages.all_notifications'))

@section('content')
<style>
    .notifications-container {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
        padding: 15px;
        background-color: var(--light-color);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 10px 15px;
        background-color: var(--primary-color);
        color: #fff;
        border-radius: 8px;
    }

    .header-section h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }

    .notification-card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        padding: 15px;
        margin-bottom: 15px;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .notification-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .notification-card.unread {
        background-color: #f0f8ff;
        border-right: 4px solid var(--primary-color);
    }

    .notification-card.unread.rtl {
        border-right: none;
        border-left: 4px solid var(--primary-color);
    }

    .notification-icon {
        font-size: 1.5rem;
        color: var(--primary-color);
    }

    .notification-content {
        flex-grow: 1;
    }

    .notification-title {
        font-size: 1rem;
        font-weight: 500;
        color: var(--dark-color);
        margin: 0;
    }

    .notification-comment {
        font-size: 0.9rem;
        color: #4a4a4a;
        margin-top: 5px;
    }

    .notification-time {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 5px;
        direction: ltr; /* Ensure timestamp is LTR for consistency */
    }

    .btn-back, .btn-delete-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        padding: 8px 16px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-back i, .btn-delete-all i {
        font-size: 1.1rem;
    }

    .btn-back:hover, .btn-delete-all:hover {
        opacity: 0.9;
    }

    .notifications-container::-webkit-scrollbar {
        width: 6px;
    }

    .notifications-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .notifications-container::-webkit-scrollbar-thumb {
        background: var(--primary-color);
        border-radius: 10px;
    }

    .notifications-container::-webkit-scrollbar-thumb:hover {
        background: #236B8E;
    }

    @media (max-width: 768px) {
        .header-section h2 {
            font-size: 1.25rem;
        }
        .notification-card {
            padding: 10px;
            gap: 10px;
        }
        .notification-icon {
            font-size: 1.2rem;
        }
        .notification-title {
            font-size: 0.9rem;
        }
        .notification-comment {
            font-size: 0.8rem;
        }
        .notification-time {
            font-size: 0.75rem;
        }
        .btn-back, .btn-delete-all {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
    }
</style>

<div class="container">
    <div class="header-section">
        <h2 class="mb-0" data-translate="all_notifications">{{ __('messages.all_notifications') }}</h2>
    </div>

    <div class="notifications-container">
        @forelse ($notifications as $notification)
            @php
                $actionData = json_decode($notification->action, true);
                $actionKey = is_array($actionData) ? ($actionData['key'] ?? 'action_request_unknown') : $notification->action;
                $params = is_array($actionData) ? ($actionData['params'] ?? []) : [];
                $translatedText = __('messages.' . $actionKey, $params);
                $comment = isset($params['comment']) ? $params['comment'] : null;
                $icon = 'bi-bell';

                // Set icon based on action type
                switch ($actionKey) {
                    case 'action_request_pending':
                        $icon = 'bi-hourglass-split';
                        break;
                    case 'action_request_accepted':
                        $icon = 'bi-check-circle';
                        break;
                    case 'action_request_rejected':
                        $icon = 'bi-x-circle';
                        break;
                    case 'action_request_unknown':
                        $icon = 'bi-question-circle';
                        break;
                    case 'action_login':
                        $icon = 'bi-box-arrow-in-right';
                        break;
                    case 'action_change_full_name':
                        $icon = 'bi-person';
                        break;
                    case 'action_change_phone_number':
                        $icon = 'bi-telephone';
                        break;
                    case 'action_change_location':
                        $icon = 'bi-geo-alt';
                        break;
                    case 'action_change_password':
                        $icon = 'bi-lock';
                        break;
                    case 'action_profile_update':
                        $icon = 'bi-person-check';
                        break;
                }
            @endphp
            <div class="notification-card {{ $notification->is_read == 0 ? 'unread' : '' }} {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                <i class="bi {{ $notification->is_read == 0 ? $icon . '-fill' : $icon }} notification-icon"></i>
                <div class="notification-content">
                    <p class="notification-title" data-translate="{{ $actionKey }}" data-params='{{ json_encode($params) }}'>{{ $translatedText }}</p>
                    @if ($actionKey === 'action_request_rejected' && isset($params['reason']))
                        <p class="notification-comment">{{ $params['reason'] }}</p>
                    @elseif ($comment)
                        <p class="notification-comment">{{ $comment }}</p>
                    @endif
                    <p class="notification-time" data-raw-time="{{ $notification->timestamp ? $notification->timestamp : '' }}">
                        {{ $notification->timestamp ? \Carbon\Carbon::parse($notification->timestamp)->format('Y-m-d H:i') : __('messages.not_available') }}
                    </p>
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <span data-translate="no_notifications">{{ __('messages.no_notifications') }}</span>
            </div>
        @endforelse
    </div>

    @if (auth()->check())
        <div class="mt-4 d-flex justify-content-between">
            <a href="{{ auth()->user()->role_id == 2 ? route('dashboard.admin') : route('dashboard.user') }}" class="btn btn-primary btn-back">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-circle"></i>
                <span data-translate="back_to_dashboard">{{ __('messages.back_to_dashboard') }}</span>
            </a>
            <button class="btn btn-danger btn-delete-all" id="deleteAllNotifications" data-csrf="{{ csrf_token() }}" {{ $notifications->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-trash"></i>
                <span data-translate="delete_all">{{ __('messages.delete_all') }}</span>
            </button>
        </div>
    @else
        <a href="{{ route('home') }}" class="btn btn-primary mt-4 btn-back">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-circle"></i>
            <span data-translate="back_home">{{ __('messages.back_home') }}</span>
        </a>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteAllButton = document.getElementById('deleteAllNotifications');

        if (deleteAllButton) {
            deleteAllButton.addEventListener('click', function () {
                if (confirm(window.translations.notifications_delete_confirm || '{{ __('messages.notifications_delete_confirm') }}')) {
                    $.ajax({
                        url: '{{ route("notifications.delete-all") }}',
                        method: 'POST',
                        data: {
                            _token: deleteAllButton.getAttribute('data-csrf')
                        },
                        success: function (response) {
                            if (response.success) {
                                alert(window.translations.notifications_delete_success || '{{ __('messages.notifications_delete_success') }}');
                                location.reload();
                            } else {
                                alert((window.translations.error_occurred || '{{ __('messages.error_occurred') }}') + ': ' + response.message);
                            }
                        },
                        error: function (xhr) {
                            console.error('Error deleting notifications:', xhr.responseText);
                            alert(window.translations.notifications_delete_fail || '{{ __('messages.notifications_delete_fail') }}');
                        }
                    });
                }
            });
        }

        // Update notification actions, comments, and timestamps on language change
        document.addEventListener('languageChanged', function (e) {
            const locale = e.detail.locale;
            const translations = e.detail.translations;

            // Update notification titles and comments
            document.querySelectorAll('.notification-card').forEach(card => {
                const titleElement = card.querySelector('.notification-title');
                const commentElement = card.querySelector('.notification-comment');
                const actionKey = titleElement.getAttribute('data-translate');
                const params = JSON.parse(titleElement.getAttribute('data-params') || '{}');
                titleElement.textContent = translations[actionKey] ? translations[actionKey].replace(/:request_id|:reason|:comment/g, (match) => params[match.slice(1)] || '') : titleElement.textContent;
                if (commentElement && params.comment) {
                    commentElement.textContent = params.comment;
                }

                // Update timestamp format based on locale
                const timeElement = card.querySelector('.notification-time');
                const rawTime = timeElement.getAttribute('data-raw-time');
                if (rawTime && rawTime !== '{{ __('messages.not_available') }}') {
                    const date = new Date(rawTime);
                    if (!isNaN(date)) {
                        timeElement.textContent = date.toLocaleString(locale === 'ar' ? 'ar-EG' : 'en-US', {
                            year: 'numeric',
                            month: 'numeric',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } else {
                        timeElement.textContent = translations.not_available || '{{ __('messages.not_available') }}';
                    }
                } else {
                    timeElement.textContent = translations.not_available || '{{ __('messages.not_available') }}';
                }

                // Update RTL/LTR classes
                card.classList.remove('rtl', 'ltr');
                card.classList.add(locale === 'ar' ? 'rtl' : 'ltr');
            });
        });
    });
</script>
@endpush
@endsection
