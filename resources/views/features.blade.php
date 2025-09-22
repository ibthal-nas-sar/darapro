@extends('layouts.app')

@section('title', __('messages.features'))

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>

    .features-page-container {
        font-family: 'Tajawal', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: #f8f9fa;
        min-height: calc(100vh - 90px);
        padding: 20px;
        direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
    }

    /* Gradient header for cards */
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
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%; /* Ensure equal height in row */
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    /* Feature card content */
    .feature-icon {
        text-align: center;
        padding: 1rem 0;
        color: #2E86AB;
        font-size: 2.5rem;
    }

    .feature-content {
        flex-grow: 1;
    }

    .feature-content h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2E86AB;
        margin-bottom: 1rem;
        text-align: center;
    }

    .feature-content p {
        color: #2c3e50;
        line-height: 1.7;
        margin-bottom: 1rem;
        text-align: justify;
    }

    .feature-badge {
        background: #2E86AB;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-block;
        margin-top: 10px;
        align-self: {{ app()->getLocale() === 'ar' ? 'flex-end' : 'flex-start' }};
    }

    /* Back button */
    .btn-primary {
        background-color: #2E86AB;
        border: none;
        border-radius: 6px;
        padding: 0.5rem 1.5rem;
        transition: background-color 0.3s ease, transform 0.3s ease;
        color: white;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary:hover {
        background-color: #4ECDC4;
        transform: translateY(-2px);
        color: white;
    }

    /* Footer */
    .footer {
        text-align: center;
        padding: 20px 0;
        color: #2c3e50;
        font-size: 0.9rem;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .feature-content h3 {
            font-size: 1.3rem;
        }

        .feature-icon {
            font-size: 2rem;
        }

        .btn-primary {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }

    /* Animations */
    .floating {
        animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
</style>
@endsection

@section('content')
<div class="features-page-container">
    <div class="container-fluid py-4">
        <div class="card">
            <div class="card-header bg-gradient-primary">
                <h5 class="mb-0" data-translate="features_title">{{ __('messages.features_title') }}</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="/assets/images/logo.png" alt="{{ __('messages.app_title') }}" class="floating" style="height: 80px;">
                    <p data-translate="features_subtitle" class="text-muted mt-2">{{ __('messages.features_subtitle') }}</p>
                </div>
                <div class="features-grid">
                    <!-- Row 1 -->
                    <div class="row mb-4">
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-clipboard-data"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="damage_registration">{{ __('messages.damage_registration') }}</h3>
                                        <p data-translate="damage_registration_desc">{{ __('messages.damage_registration_desc') }}</p>
                                        <span class="feature-badge" data-translate="basic_feature">{{ __('messages.basic_feature') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-database"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="central_database">{{ __('messages.central_database') }}</h3>
                                        <p data-translate="central_database_desc">{{ __('messages.central_database_desc') }}</p>
                                        <span class="feature-badge" data-translate="security_feature">{{ __('messages.security_feature') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-graph-up"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="analytics_dashboard">{{ __('messages.analytics_dashboard') }}</h3>
                                        <p data-translate="analytics_dashboard_desc">{{ __('messages.analytics_dashboard_desc') }}</p>
                                        <span class="feature-badge" data-translate="advanced_analysis">{{ __('messages.advanced_analysis') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Row 2 -->
                    <div class="row mb-4">
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="automated_reports">{{ __('messages.automated_reports') }}</h3>
                                        <p data-translate="automated_reports_desc">{{ __('messages.automated_reports_desc') }}</p>
                                        <span class="feature-badge" data-translate="professional_report">{{ __('messages.professional_report') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="user_management">{{ __('messages.user_management') }}</h3>
                                        <p data-translate="user_management_desc">{{ __('messages.user_management_desc') }}</p>
                                        <span class="feature-badge" data-translate="full_flexibility">{{ __('messages.full_flexibility') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-shield-lock"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="data_security">{{ __('messages.data_security') }}</h3>
                                        <p data-translate="data_security_desc">{{ __('messages.data_security_desc') }}</p>
                                        <span class="feature-badge" data-translate="comprehensive_protection">{{ __('messages.comprehensive_protection') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Row 3 -->
                    <div class="row mb-4">
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="geolocation">{{ __('messages.geolocation') }}</h3>
                                        <p data-translate="geolocation_desc">{{ __('messages.geolocation_desc') }}</p>
                                        <span class="feature-badge" data-translate="accurate_positioning">{{ __('messages.accurate_positioning') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-bell"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="notification_system">{{ __('messages.notification_system') }}</h3>
                                        <p data-translate="notification_system_desc">{{ __('messages.notification_system_desc') }}</p>
                                        <span class="feature-badge" data-translate="instant_followup">{{ __('messages.instant_followup') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="feature-icon">
                                        <i class="bi bi-phone"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 data-translate="responsive_interface">{{ __('messages.responsive_interface') }}</h3>
                                        <p data-translate="responsive_interface_desc">{{ __('messages.responsive_interface_desc') }}</p>
                                        <span class="feature-badge" data-translate="modern_design">{{ __('messages.modern_design') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        <span data-translate="back_to_home">{{ __('messages.back_to_home') }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer">
            <p data-translate="copyright">{{ __('messages.copyright') }}</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Update text direction based on language
        const updateTextDirection = () => {
            const featureCards = document.querySelectorAll('.features-page-container .card');
            featureCards.forEach(card => {
                const content = card.querySelector('.feature-content');
                if (content) {
                    content.style.textAlign = document.documentElement.dir === 'rtl' ? 'right' : 'left';
                }
            });
        };

        // Run on page load
        updateTextDirection();

        // Listen for language change event from app.blade.php
        document.addEventListener('languageChanged', updateTextDirection);
    });
</script>
@endsection
