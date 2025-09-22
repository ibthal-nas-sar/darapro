@extends('layouts.app')

@section('title', __('messages.home'))

@section('content')
    <div class="home-page">
        <!-- Hero Section -->
        <section class="hero-section py-5 text-center text-white" style="background: url('/assets/images/gaza_siege_background.png') no-repeat center center/cover; min-height: 80vh; position: relative; animation: fadeIn 2s ease-in-out;">
            <div class="container py-4" style="position: relative; z-index: 1;">
                <h1 class="display-4 fw-bold" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5); animation: slideIn 1.5s ease-out;" data-translate="gaza_damage_assessment_system">{{ __('messages.gaza_damage_assessment_system') }}</h1>
                <p class="lead mb-4" style="max-width: 700px; margin: 0 auto; text-shadow: 1px 1px 3px rgba(0,0,0,0.5); animation: fadeInUp 2s ease-out;" data-translate="advanced_platform_for_documenting_losses_and_reconstruction_support">{{ __('messages.advanced_platform_for_documenting_losses_and_reconstruction_support') }}</p>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg animate__animated animate__pulse animate__infinite" data-translate="login">{{ __('messages.login') }}</a>
                @endguest
            </div>
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 0;"></div>
        </section>

        <!-- Features Section -->
        <section class="features-section py-5 bg-light" id="features">
            <div class="container">
                <h2 class="text-center mb-5 text-primary fw-bold animate__animated animate__zoomIn" data-translate="system_features">{{ __('messages.system_features') }}</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 feature-card border-0 shadow-sm animate__animated animate__fadeInUp">
                            <div class="card-body text-center">
                                <i class="bi bi-check-circle-fill display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold" data-translate="accurate_documentation">{{ __('messages.accurate_documentation') }}</h4>
                                <p class="card-text" data-translate="record_damage_accurately_with_reliable_data">{{ __('messages.record_damage_accurately_with_reliable_data') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 feature-card border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                            <div class="card-body text-center">
                                <i class="bi bi-bar-chart-fill display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold" data-translate="advanced_analysis">{{ __('messages.advanced_analysis') }}</h4>
                                <p class="card-text" data-translate="analyze_data_for_loss_assessment_and_decisions">{{ __('messages.analyze_data_for_loss_assessment_and_decisions') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 feature-card border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                            <div class="card-body text-center">
                                <i class="bi bi-shield-fill display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold" data-translate="high_security">{{ __('messages.high_security') }}</h4>
                                <p class="card-text" data-translate="protect_user_data_with_latest_encryption">{{ __('messages.protect_user_data_with_latest_encryption') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>




<!-- Sectors Overview -->
<section class="sectors-section py-5">
    <div class="container">
        <h2 class="text-center mb-5 text-primary fw-bold animate_animated animate_zoomIn" data-translate="damaged_sectors_in_gaza">{{ __('messages.damaged_sectors_in_gaza') }}</h2>
        <div class="row g-4">
            <!-- Health Sector -->
            <div class="col-12">
                <div class="sector-slider text-center">
                    <h3 class="text-primary fw-bold mb-3" data-translate="health_sector">{{ __('messages.health_sector') }}</h3>
                    <div class="sector-content mx-3" id="health-slider">
                        <div class="card sector-card h-100 shadow-sm border-0 active">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_health_shifa.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.shifa_hospital_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="shifa_hospital">{{ __('messages.shifa_hospital') }}</h5>
                                <p class="card-text text-muted" data-translate="shifa_hospital_description">{{ __('messages.shifa_hospital_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_health_shifa.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.shifa_hospital_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                        <div class="card sector-card h-100 shadow-sm border-0 active">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_health_nasser.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.nasser_hospital_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="nasser_hospital">{{ __('messages.nasser_hospital') }}</h5>
                                <p class="card-text text-muted" data-translate="nasser_hospital_description">{{ __('messages.nasser_hospital_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_health_nasser.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.nasser_hospital_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                        <div class="card sector-card h-100 shadow-sm border-0">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_health_kamal.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.kamal_adwan_hospital_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="kamal_adwan_hospital">{{ __('messages.kamal_adwan_hospital') }}</h5>
                                <p class="card-text text-muted" data-translate="kamal_adwan_hospital_description">{{ __('messages.kamal_adwan_hospital_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_health_kamal.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.kamal_adwan_hospital_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Religious Sector -->
            <div class="col-12 mt-5">
                <div class="sector-slider text-center">
                    <h3 class="text-primary fw-bold mb-3" data-translate="religious_sector">{{ __('messages.religious_sector') }}</h3>
                    <div class="sector-content mx-3" id="religious-slider">
                        <div class="card sector-card h-100 shadow-sm border-0 active">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_religious_omar.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.omar_mosque_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="omar_mosque">{{ __('messages.omar_mosque') }}</h5>
                                <p class="card-text text-muted" data-translate="omar_mosque_description">{{ __('messages.omar_mosque_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_religious_omar.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.omar_mosque_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                        <div class="card sector-card h-100 shadow-sm border-0 active">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_alhasaini_mosque.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.hasaina_mosque_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="hasaina_mosque">{{ __('messages.hasaina_mosque') }}</h5>
                                <p class="card-text text-muted" data-translate="hasaina_mosque_description">{{ __('messages.hasaina_mosque_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_alhasaini_mosque.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.hasaina_mosque_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                        <div class="card sector-card h-100 shadow-sm border-0">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/before_religious_porphyrios.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.porphyrios_church_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title" data-translate="porphyrios_church">{{ __('messages.porphyrios_church') }}</h5>
                                <p class="card-text text-muted" data-translate="porphyrios_church_description">{{ __('messages.porphyrios_church_description') }}</p>
                            </div>
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/sectors/after_religious_porphyrios.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.porphyrios_church_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                                <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .sector-content {
        display: flex;
        justify-content: center; /* تركيز الـ cards في الوسط */
        gap: 20px;
        overflow-x: auto;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 10px;
    }
    .sector-card {
        flex: 0 0 300px; /* عرض ثابت لكل card */
        max-width: 300px; /* تحديد أقصى عرض */
    }
    .sector-img {
        height: 150px !important; /* ارتفاع ثابت للصور */
        width: 100%; /* عرض الصورة يملأ الـ card */
        object-fit: cover; /* الحفاظ على نسبة الصورة */
    }
</style>
                   <!-- Education Sector -->
<div class="col-12 mt-5">
    <div class="sector-slider text-center">
        <h3 class="text-primary fw-bold mb-3" data-translate="education_sector">{{ __('messages.education_sector') }}</h3>
        <div class="sector-content mx-3" id="education-slider">
            <div class="card sector-card h-100 shadow-sm border-0 active">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/before_edu_islamic.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.islamic_university_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="islamic_university">{{ __('messages.islamic_university') }}</h5>
                    <p class="card-text text-muted" data-translate="islamic_university_description">{{ __('messages.islamic_university_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/after_edu_islamic.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.islamic_university_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
            <div class="card sector-card h-100 shadow-sm border-0 active">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/before_edu_fakhoura.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.fakhoura_school_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="fakhoura_school">{{ __('messages.fakhoura_school') }}</h5>
                    <p class="card-text text-muted" data-translate="fakhoura_school_description">{{ __('messages.fakhoura_school_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/after_edu_fakhoura.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.fakhoura_school_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
            <div class="card sector-card h-100 shadow-sm border-0">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/before_edu_azhar.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.azhar_university_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="azhar_university">{{ __('messages.azhar_university') }}</h5>
                    <p class="card-text text-muted" data-translate="azhar_university_description">{{ __('messages.azhar_university_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/after_edu_azhar_.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.azhar_university_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>


                 <!-- Entertainment Sector -->
<div class="col-12 mt-5">
    <div class="sector-slider text-center">
        <h3 class="text-primary fw-bold mb-3" data-translate="entertainment_sector">{{ __('messages.entertainment_sector') }}</h3>
        <div class="sector-content mx-3" id="entertainment-slider">
            <div class="card sector-card h-100 shadow-sm border-0 active">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_mena _gaza_before.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.gaza_port_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="gaza_port">{{ __('messages.gaza_port') }}</h5>
                    <p class="card-text text-muted" data-translate="gaza_port_description">{{ __('messages.gaza_port_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_mena _gaza_after.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.gaza_port_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
            <div class="card sector-card h-100 shadow-sm border-0 active">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_algondy_before.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.unknown_soldier_park_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="unknown_soldier_park">{{ __('messages.unknown_soldier_park') }}</h5>
                    <p class="card-text text-muted" data-translate="unknown_soldier_park_description">{{ __('messages.unknown_soldier_park_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_algondy_after.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.unknown_soldier_park_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
            <div class="card sector-card h-100 shadow-sm border-0">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_alkateba_befor.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.kateba_park_before') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-dark text-white p-1 small" data-translate="before">{{ __('messages.before') }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title" data-translate="kateba_park">{{ __('messages.kateba_park') }}</h5>
                    <p class="card-text text-muted" data-translate="kateba_park_description">{{ __('messages.kateba_park_description') }}</p>
                </div>
                <div class="position-relative">
                    <img src="{{ asset('assets/images/sectors/entertainment_alkateba_after.jpg') }}" class="card-img-top sector-img" alt="{{ __('messages.kateba_park_after') }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                    <span class="position-absolute top-0 start-0 bg-danger text-white p-1 small" data-translate="after">{{ __('messages.after') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Full-Width Interactive Map -->
        <section class="map-section py-5">
            <div class="container-fluid p-0">
                <h2 class="text-center mb-5 text-primary fw-bold animate__animated animate__zoomIn" data-translate="interactive_map">{{ __('messages.interactive_map') }}</h2>
                <div class="map-container" style="height: 600px; width: 100%; max-width: 1200px; margin: 0 auto; position: relative;">
                    <div id="map" style="height: 100%; width: 100%; border: 2px solid var(--primary-color, #003087); box-shadow: 0 4px 12px rgba(0, 48, 135, 0.3); border-radius: 8px;"></div>
                    <div id="map-error" class="text-center text-danger" style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000;" data-translate="map_load_failure">{{ __('messages.map_load_failure') }}</div>
                </div>
            </div>
        </section>

        <!-- Follow Us Section -->
        <section class="follow-us-section py-5 bg-light">
            <div class="container text-center">
                <h2 class="text-primary fw-bold mb-5 animate__animated animate__zoomIn" data-translate="contact_us">{{ __('messages.contact_us') }}</h2>
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <a href="https://www.facebook.com/profile.php?id=61579003628066&mibextid=ZbWKwL" target="_blank" class="social-icon d-flex flex-column align-items-center" aria-label="{{ __('messages.facebook') }}">
                        <div class="icon-wrapper">
                            <svg class="social-icon-svg" width="32" height="32" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="facebook-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#0052cc;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#003087;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#facebook-grad)" d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H7v-3h3V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                            </svg>
                        </div>
                        <span class="social-text" data-translate="facebook">{{ __('messages.facebook') }}</span>
                    </a>
                    <a href="https://www.instagram.com/daraproject1?igsh=MTc4aXB6dXZ1cHdkeg%3D%3D" target="_blank" class="social-icon d-flex flex-column align-items-center" aria-label="{{ __('messages.instagram') }}">
                        <div class="icon-wrapper">
                            <svg class="social-icon-svg" width="32" height="32" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="instagram-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#0052cc;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#003087;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#instagram-grad)" d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5a4.25 4.25 0 0 0 4.25 4.25h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5a4.25 4.25 0 0 0-4.25-4.25h-8.5zm4.25 2.75a6 6 0 1 1 0 12 6 6 0 0 1 0-12zm0 1.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zm5.5-1.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                            </svg>
                        </div>
                        <span class="social-text" data-translate="instagram">{{ __('messages.instagram') }}</span>
                    </a>

                    <a href="daraproject1@gmail.com" class="social-icon d-flex flex-column align-items-center" aria-label="{{ __('messages.gmail') }}">
                        <div class="icon-wrapper">
                            <svg class="social-icon-svg" width="32" height="32" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="gmail-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#0052cc;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#003087;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#gmail-grad)" d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 2v1.6l-8 5.33-8-5.33V6h16zm-16 12V9.6l8 5.33 8-5.33V18H4z"/>
                            </svg>
                        </div>
                        <span class="social-text" data-translate="gmail">{{ __('messages.gmail') }}</span>
                    </a>
                </div>
            </div>
        </section>


    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.6.0/css/all.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        :root {
            --primary-color: #003087;
            --secondary-color: #f4a261;
            --bg-light: #f8f9fa;
        }
        .hero-section { position: relative; }
        .hero-section::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 0; }
        .sectors-section .card { transition: transform 0.3s ease; cursor: pointer; }
        .sectors-section .card:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .card-img-top { border-bottom: 1px solid #ddd; }
        .position-absolute { z-index: 1; }
        .map-container { position: relative; }
        .sector-slider .sector-content { width: 100%; overflow-x: auto; scroll-behavior: smooth; -webkit-overflow-scrolling: touch; padding-bottom: 10px; }
        .sector-slider .card { min-width: 300px; margin-right: 15px; }
        .sector-slider .card.active { display: inline-block; }
        .news-section .card { transition: transform 0.3s ease; }
        .news-section .card:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .custom-marker { transition: transform 0.3s ease; }
        .custom-marker:hover { transform: scale(1.2); }
        .social-icon { text-decoration: none; transition: opacity 0.3s ease; }
        .social-icon:hover { opacity: 0.8; }
        .icon-wrapper {
            width: 48px;
            height: 48px;
            background: #f0f4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 48, 135, 0.1);
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .social-icon:hover .icon-wrapper {
            background: #e6ecff;
            transform: scale(1.1);
        }
        .social-icon-svg { width: 32px; height: 32px; }
        .social-text { font-size: 1rem; color: var(--primary-color, #003087); font-weight: 500; margin-top: 0.5rem; }

        @media (max-width: 768px) {
            .row-cols-md-3 { row-cols-1 !important; }
            .card-img-top { height: 120px; }
            .hero-section h1 { font-size: 2rem; }
            .map-container { height: 400px; }
            .sector-slider .card { min-width: 250px; }
            .news-section .col-md-4 { flex: 0 0 100%; max-width: 100%; }
            .icon-wrapper { width: 40px; height: 40px; }
            .social-icon-svg { width: 28px; height: 28px; }
            .social-text { font-size: 0.9rem; }
        }
    </style>
@endpush


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Debounce function to limit rapid map interactions
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Card interactions
            const cards = document.querySelectorAll('.sector-card');
            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const title = card.querySelector('.card-title').textContent;
                    const description = card.querySelector('.card-text').textContent;
                    alert(`تفاصيل ${title}: ${description}`);
                });
                card.addEventListener('mouseover', () => card.style.transform = 'scale(1.05)');
                card.addEventListener('mouseout', () => card.style.transform = 'scale(1)');
            });

            // Auto-scroll for sliders
            const sliders = ['health', 'religious', 'education', 'entertainment'];
            sliders.forEach(sliderId => {
                const slider = document.getElementById(`${sliderId}-slider`);
                if (slider) {
                    slider.addEventListener('wheel', (e) => {
                        e.preventDefault();
                        slider.scrollLeft += e.deltaY;
                    });
                } else {
                    console.warn(`Slider with ID ${sliderId}-slider not found in the DOM.`);
                }
            });

            // Map initialization
            if (typeof L !== 'undefined') {
                const map = L.map('map', {
                    center: [31.50, 34.47],
                    zoom: 12,
                    minZoom: 11,
                    maxZoom: 18,
                    maxBounds: [[31.25, 34.25], [31.65, 34.65]],
                    maxBoundsViscosity: 1.0,
                    zoomControl: true,
                    attributionControl: true
                });

                // Primary and fallback tile layers
                const tileProviders = [
                    {
                        url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                        options: {
                            maxZoom: 18,
                            tileSize: 256,
                            zoomOffset: 0,
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }
                    },
                    {
                        url: 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
                        options: {
                            maxZoom: 17,
                            tileSize: 256,
                            zoomOffset: 0,
                            attribution: '&copy; <a href="https://opentopomap.org">OpenTopoMap</a> contributors'
                        }
                    }
                ];

                let currentProviderIndex = 0;
                let tileLayer = L.tileLayer(tileProviders[currentProviderIndex].url, tileProviders[currentProviderIndex].options).addTo(map);

                // Handle tile errors with retry and fallback
                let tileErrorCount = 0;
                const maxRetries = 3;
                const maxErrorsBeforeFallback = 5;

                tileLayer.on('tileerror', (error, tile) => {
                    console.warn(`فشل تحميل بلاطة: ${tile.src}`);
                    tileErrorCount++;
                    if (tileErrorCount > maxErrorsBeforeFallback && currentProviderIndex < tileProviders.length - 1) {
                        console.log('Switching to fallback tile provider...');
                        map.removeLayer(tileLayer);
                        currentProviderIndex++;
                        tileLayer = L.tileLayer(tileProviders[currentProviderIndex].url, tileProviders[currentProviderIndex].options).addTo(map);
                        tileErrorCount = 0;
                    } else {
                        setTimeout(() => {
                            const retryCount = tile.dataset.retryCount ? parseInt(tile.dataset.retryCount) + 1 : 1;
                            if (retryCount <= maxRetries) {
                                tile.src = tile.src + (tile.src.includes('?') ? '&' : '?') + 'retry=' + Date.now();
                                tile.dataset.retryCount = retryCount;
                                console.log(`Retrying tile: ${tile.src} (Attempt ${retryCount})`);
                            } else {
                                console.warn(`Max retries reached for tile: ${tile.src}`);
                            }
                        }, 1000);
                    }

                    if (tileErrorCount > maxErrorsBeforeFallback * 2) {
                        document.getElementById('map-error').style.display = 'block';
                    }
                });

                tileLayer.on('tileload', () => {
                    document.getElementById('map-error').style.display = 'none';
                    tileErrorCount = Math.max(0, tileErrorCount - 1);
                });

                const debouncedMove = debounce(() => {
                    map.panInsideBounds([[31.25, 34.25], [31.65, 34.65]], { animate: false });
                }, 100);

                map.on('drag', debouncedMove);
                map.on('zoom', debouncedMove);

                window.addEventListener('resize', () => {
                    map.invalidateSize();
                });

                const sectors = [
                    // Health Sector
                    { name: __('messages.shifa_hospital'), lat: 31.523, lng: 34.451, sector: __('messages.health_sector'), status: __('messages.shifa_hospital_description'), beforeImage: '/assets/images/sectors/before_health_shifa.jpg', afterImage: '/assets/images/sectors/after_health_shifa.jpg' },
                    { name: __('messages.nasser_hospital'), lat: 31.337, lng: 34.298, sector: __('messages.health_sector'), status: __('messages.nasser_hospital_description'), beforeImage: '/assets/images/sectors/before_health_nasser.jpg', afterImage: '/assets/images/sectors/after_health_nasser.jpg' },
                    { name: __('messages.kamal_adwan_hospital'), lat: 31.557, lng: 34.487, sector: __('messages.health_sector'), status: __('messages.kamal_adwan_hospital_description'), beforeImage: '/assets/images/sectors/before_health_kamal.jpg', afterImage: '/assets/images/sectors/after_health_kamal.jpg' },
                    // Religious Sector
                    { name: __('messages.omar_mosque'), lat: 31.501, lng: 34.466, sector: __('messages.religious_sector'), status: __('messages.omar_mosque_description'), beforeImage: '/assets/images/sectors/before_religious_omar.jpg', afterImage: '/assets/images/sectors/after_religious_omar.jpg' },
                    { name: __('messages.hasaina_mosque'), lat: 31.505, lng: 34.470, sector: __('messages.religious_sector'), status: __('messages.hasaina_mosque_description'), beforeImage: '/assets/images/sectors/before_alhasaini_mosque.jpg', afterImage: '/assets/images/sectors/after_alhasaini_mosque.jpg' },
                    { name: __('messages.porphyrios_church'), lat: 31.498, lng: 34.464, sector: __('messages.religious_sector'), status: __('messages.porphyrios_church_description'), beforeImage: '/assets/images/sectors/before_religious_porphyrios.jpg', afterImage: '/assets/images/sectors/after_religious_porphyrios.jpg' },
                    // Education Sector
                    { name: __('messages.islamic_university'), lat: 31.493, lng: 34.449, sector: __('messages.education_sector'), status: __('messages.islamic_university_description'), beforeImage: '/assets/images/sectors/before_edu_islamic.jpg', afterImage: '/assets/images/sectors/after_edu_islamic.jpg' },
                    { name: __('messages.fakhoura_school'), lat: 31.537, lng: 34.473, sector: __('messages.education_sector'), status: __('messages.fakhoura_school_description'), beforeImage: '/assets/images/sectors/before_edu_fakhoura.jpg', afterImage: '/assets/images/sectors/after_edu_fakhoura.jpg' },
                    { name: __('messages.azhar_university'), lat: 31.497, lng: 34.454, sector: __('messages.education_sector'), status: __('messages.azhar_university_description'), beforeImage: '/assets/images/sectors/before_edu_azhar.jpg', afterImage: '/assets/images/sectors/after_edu_azhar_.jpg' },
                    // Entertainment Sector
                    { name: __('messages.gaza_port'), lat: 31.502, lng: 34.463, sector: __('messages.entertainment_sector'), status: __('messages.gaza_port_description'), beforeImage: '/assets/images/sectors/entertainment_mena_gaza_before.jpg', afterImage: '/assets/images/sectors/entertainment_mena_gaza_after.jpg' },
                    { name: __('messages.unknown_soldier_park'), lat: 31.512, lng: 34.468, sector: __('messages.entertainment_sector'), status: __('messages.unknown_soldier_park_description'), beforeImage: '/assets/images/sectors/entertainment_algondy_before.jpg', afterImage: '/assets/images/sectors/entertainment_algondy_after.jpg' },
                    { name: __('messages.kateba_park'), lat: 31.494, lng: 34.461, sector: __('messages.entertainment_sector'), status: __('messages.kateba_park_description'), beforeImage: '/assets/images/sectors/entertainment_alkateba_before.jpg', afterImage: '/assets/images/sectors/entertainment_alkateba_after.jpg' }
                ];

                sectors.forEach(sector => {
                    const marker = L.marker([sector.lat, sector.lng], {
                        icon: L.divIcon({
                            className: 'custom-marker',
                            html: `<div style="background: var(--primary-color, #003087); color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px;">${sector.name.charAt(0)}</div>`,
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        })
                    }).addTo(map);

                    marker.bindPopup(`
                        <b>${sector.name}</b><br>
                        <span>${sector.sector}</span><br>
                        <p>${sector.status}</p>
                        <div>
                            <img src="${sector.beforeImage}" alt="${sector.name} ${__('messages.before')}" style="width: 100px; height: auto; margin: 5px 0;" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                            <img src="${sector.afterImage}" alt="${sector.name} ${__('messages.after')}" style="width: 100px; height: auto; margin: 5px 0;" onerror="this.onerror=null; this.src='{{ asset('assets/images/default.jpg') }}';">
                        </div>
                        <button onclick="map.setView([${sector.lat}, ${sector.lng}], 16)" class="btn btn-sm btn-primary mt-2" data-translate="zoom_in">{{ __('messages.zoom_in') }}</button>
                    `, { autoClose: false, closeOnClick: false });

                    marker.on('click', () => {
                        map.setView([sector.lat, sector.lng], 16, { animate: true });
                    });
                });

                setTimeout(() => {
                    map.invalidateSize();
                }, 100);
            } else {
                console.error('فشل تحميل مكتبة Leaflet');
                document.getElementById('map-error').style.display = 'block';
            }

            // Check Font Awesome loading
            if (typeof window.FontAwesome === 'undefined') {
                console.error('فشل تحميل مكتبة Font Awesome');
                const socialIcons = document.querySelectorAll('.social-icon i');
                socialIcons.forEach(icon => {
                    icon.style.display = 'none';
                    const fallbackText = document.createElement('span');
                    fallbackText.textContent = icon.classList.contains('fa-facebook-f') ? '{{ __('messages.facebook') }}' :
                                             icon.classList.contains('fa-instagram') ? '{{ __('messages.instagram') }}' :
                                             '{{ __('messages.telegram') }}';
                    fallbackText.style.color = 'var(--primary-color, #003087)';
                    icon.parentNode.appendChild(fallbackText);
                });
            }
        });
    </script>
@endpush
