@extends('layouts.app')

@section('title', __('messages.debug_message_system'))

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
        background: url('/assets/images/gaza.png') no-repeat center center fixed;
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

    .debug-wrapper {
        min-height: 80vh;
        display: grid;
        place-items: center;
        position: relative;
        z-index: 1;
        padding: 10px;
        padding-top: 50px;
        box-sizing: border-box;
    }

    .debug-container {
        max-width: 800px;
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

    .debug-header {
        margin-bottom: 20px;
    }

    .debug-header h2 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.6rem;
        margin: 0;
    }

    .debug-header p {
        color: var(--text-color);
        font-size: 0.9rem;
        margin: 5px 0 0;
    }

    .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.9rem;
        animation: slideIn 0.3s ease-in-out;
    }

    .alert-success {
        background-color: var(--success-color);
        color: white;
    }

    .alert-info {
        background-color: var(--info-color);
        color: white;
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

    .table {
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        width: 100%;
        margin-bottom: 1rem;
    }

    .table th, .table td {
        vertical-align: middle;
        padding: 12px;
    }

    .table thead th {
        background-color: var(--primary-color);
        color: white;
        border: none;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f3f5;
    }

    .badge {
        background-color: var(--primary-color);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .instructions {
        margin-top: 20px;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }

    .instructions h5 {
        color: var(--text-color);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .instructions ol {
        padding: {{ app()->getLocale() === 'ar' ? '0 40px 0 0' : '0 0 0 40px' }};
        margin: 0;
    }

    .instructions li {
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: var(--text-color);
    }

    @media (max-width: 576px) {
        .debug-wrapper {
            padding-top: 40px;
        }

        .debug-container {
            padding: 15px;
            margin: 5px;
        }

        .debug-header h2 {
            font-size: 1.3rem;
        }

        .btn-primary, .btn-secondary {
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        .table th, .table td {
            font-size: 0.8rem;
            padding: 8px;
        }
    }
</style>

<div class="debug-wrapper">
    <div class="debug-container">

        <div class="debug-header">
            <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}" style="height: 100px; margin-bottom: 15px; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            <h2 data-translate="debug_message_system">{{ __('messages.debug_message_system') }}</h2>
            <p data-translate="development_mode">{{ __('messages.development_mode') }}</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="alert" data-translate="status">
                {{ __(session('status')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('password.clearCodes') }}" class="btn-primary" data-translate="clear_messages">
                <i class="bi bi-trash"></i> {{ __('messages.clear_messages') }}
            </a>
            <a href="{{ route('password.verify') }}" class="btn-primary ms-2" data-translate="back_to_reset">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back_to_reset') }}
            </a>
        </div>

        @if(count($logs) > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th data-translate="time">{{ __('messages.time') }}</th>
                            <th data-translate="to">{{ __('messages.to') }}</th>
                            <th data-translate="code">{{ __('messages.code') }}</th>
                            <th data-translate="status">{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_reverse($logs) as $log)
                        <tr>
                            <td>{{ $log['timestamp'] }}</td>
                            <td><span class="badge">{{ $log['to'] }}</span></td>
                            <td><strong style="color: var(--primary-color); font-size: 1.2em;">{{ $log['code'] }}</strong></td>
                            <td><span class="badge" data-translate="delivered">{{ __('messages.delivered') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info" role="alert" data-translate="no_messages">
                <i class="bi bi-mobile-alt me-2"></i> {{ __('messages.no_messages') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('messages.close') }}"></button>
            </div>
        @endif

        <div class="instructions">
            <h5 data-translate="usage_instructions">{{ __('messages.usage_instructions') }}</h5>
            <ol>
                <li data-translate="instruction_1">{{ __('messages.instruction_1') }}</li>
                <li data-translate="instruction_2">{{ __('messages.instruction_2') }}</li>
                <li data-translate="instruction_3">{{ __('messages.instruction_3') }}</li>
                <li data-translate="instruction_4">{{ __('messages.instruction_4') }}</li>
            </ol>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.querySelector('.table');
        const buttons = document.querySelectorAll('.btn-primary, .btn-secondary');
        const instructions = document.querySelector('.instructions');

        // Update text alignment and direction on language change
        document.addEventListener('contentUpdated', function() {
            const isRtl = document.documentElement.dir === 'rtl';
            if (table) {
                table.style.textAlign = isRtl ? 'right' : 'left';
            }
            instructions.style.textAlign = isRtl ? 'right' : 'left';
            instructions.querySelector('ol').style.padding = isRtl ? '0 40px 0 0' : '0 0 0 40px';
            document.querySelector('.btn-secondary').style.cssText = isRtl ? 'left: 15px; right: auto;' : 'right: 15px; left: auto;';
        });

        // Translation object for JS
        window.translations = {
            debug_message_system: "{{ __('messages.debug_message_system') }}",
            development_mode: "{{ __('messages.development_mode') }}",
            clear_messages: "{{ __('messages.clear_messages') }}",
            back_to_reset: "{{ __('messages.back_to_reset') }}",
            time: "{{ __('messages.time') }}",
            to: "{{ __('messages.to') }}",
            code: "{{ __('messages.code') }}",
            status: "{{ __('messages.status') }}",
            delivered: "{{ __('messages.delivered') }}",
            no_messages: "{{ __('messages.no_messages') }}",
            close: "{{ __('messages.close') }}",
            usage_instructions: "{{ __('messages.usage_instructions') }}",
            instruction_1: "{{ __('messages.instruction_1') }}",
            instruction_2: "{{ __('messages.instruction_2') }}",
            instruction_3: "{{ __('messages.instruction_3') }}",
            instruction_4: "{{ __('messages.instruction_4') }}",
            home: "{{ __('messages.home') }}"
        };
    });
</script>
@endsection
