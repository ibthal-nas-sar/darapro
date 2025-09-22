<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DARA - @yield('title', __('messages.app_title', ['default' => 'نظام الإبلاغ عن الضرر']))</title>
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://cdn.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
    :root {
        --primary-color: #2E86AB;
        --secondary-color: #F18F01;
        --background-color: #F5F5F5;
        --notification-color: #E74C3C;
        --dark-color: #2C3E50;
        --light-color: #ECF0F1;
    }

    body {
        font-family: 'Tajawal', sans-serif;
        background-color: var(--background-color);
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    .navbar {
        background-color: rgba(46, 134, 171, 0.9);
        padding: 0.5rem 1.5rem;
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 60px;
        width: auto;
        vertical-align: middle;
        transition: filter 0.3s ease;
    }

    .navbar-brand:hover img {
        filter: brightness(1.2);
    }

    .nav-link {
        color: #fff !important;
        font-weight: 500;
        margin-left: 1rem;
        transition: color 0.3s ease;
    }

    .nav-link:hover {
        color: var(--secondary-color) !important;
    }

    .sidebar {
        background-color: rgba(46, 134, 171, 0.9);
        width: 250px;
        position: fixed;
        top: 0;
        height: 100vh;
        padding: 1rem 0;
        z-index: 999;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        overflow-y: auto;
    }

    .sidebar.rtl {
        right: 0;
        transform: translateX(0);
    }

    .sidebar.ltr {
        left: 0;
        transform: translateX(0);
    }

    .sidebar.rtl.hide {
        transform: translateX(250px);
    }

    .sidebar.ltr.hide {
        transform: translateX(-250px);
    }

    .sidebar-header img {
        height: 60px;
        width: auto;
        vertical-align: middle;
    }

    .sidebar .nav-link {
        color: #fff !important;
        font-weight: 500;
        padding: 0.75rem 2rem;
        display: block;
        text-decoration: none;
        transition: color 0.3s ease, background-color 0.3s ease;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        color: var(--secondary-color) !important;
        background-color: rgba(255, 255, 255, 0.15);
        box-shadow: inset 4px 0 0 var(--secondary-color);
    }

    .sidebar-toggle {
        position: fixed;
        top: 10px;
        z-index: 1001;
        background-color: rgba(46, 134, 171, 0.9);
        border: none;
        color: #fff;
        padding: 0.4rem 0.8rem;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        font-size: 1.1rem;
    }

    .sidebar-toggle.rtl {
        right: 15px;
    }

    .sidebar-toggle.ltr {
        left: 15px;
    }

    .sidebar-toggle:hover {
        background-color: #236B8E;
    }

    .main-content {
        padding-top: 90px;
        padding-left: 20px;
        padding-right: 20px;
        min-height: calc(100vh - 90px);
        transition: padding 0.3s ease;
        width: 100%;
        box-sizing: border-box;
    }

    .main-content.with-sidebar.rtl {
        padding-right: 270px;
        padding-left: 20px;
    }

    .main-content.with-sidebar.ltr {
        padding-left: 270px;
        padding-right: 20px;
    }

    @guest
        .sidebar, .sidebar-toggle {
            display: none !important;
        }
        .main-content {
            padding-right: 20px !important;
            padding-left: 20px !important;
        }
    @endguest

    @media (max-width: 768px) {
        .navbar-brand img { height: 40px; }
        .nav-link { margin-left: 0; margin-top: 5px; }
        .sidebar { width: 200px; }
        .main-content { padding-top: 70px; }
        .sidebar-header img { height: 50px; }
        .sidebar-toggle { top: 5px; padding: 0.3rem 0.6rem; }
        .sidebar-toggle.rtl { right: 10px; }
        .sidebar-toggle.ltr { left: 10px; }
        .main-content.with-sidebar.rtl { padding-right: 220px; padding-left: 20px; }
        .main-content.with-sidebar.ltr { padding-left: 220px; padding-right: 20px; }
    }

    .notification-icon {
        position: relative;
        cursor: pointer;
        margin-right: 1.5rem;
        color: #fff;
    }

    .notification-icon i {
        font-size: 1.2rem;
    }

    .language-buttons {
        display: flex;
        gap: 0.5rem;
        margin-right: 1rem;
    }

    .language-button {
        background-color: #fff;
        color: var(--primary-color);
        border: 1px solid var(--primary-color);
        padding: 0.3rem 0.8rem;
        border-radius: 5px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .language-button:hover {
        background-color: var(--primary-color);
        color: #fff;
    }

    .language-button.active {
        background-color: var(--primary-color);
        color: #fff;
    }

    .notification-counter {
        position: absolute;
        top: -5px;
        left: -5px;
        background-color: var(--notification-color);
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: bold;
    }

    .notification-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        width: 300px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        z-index: 1050;
        display: none;
        max-height: 400px;
        overflow-y: auto;
    }

    .notification-dropdown.show {
        display: block;
    }

    .notification-header {
        padding: 8px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notification-title {
        font-weight: 700;
        margin: 0;
        font-size: 13px;
        color: #000;
    }

    .mark-all-read {
        color: var(--primary-color);
        cursor: pointer;
        font-size: 11px;
    }

    .notification-item {
        padding: 8px 10px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .notification-item:hover {
        background-color: #f9f9f9;
    }

    .notification-item.unread {
        background-color: #f8f9fa;
    }

    .notification-content {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .notification-icon i {
        margin-right: 8px;
        color: var(--primary-color);
        font-size: 14px;
    }

    .notification-text {
        flex: 1;
        color: #000;
        font-size: 12px;
        line-height: 1.4;
    }

    .notification-text a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .notification-text a:hover {
        text-decoration: underline;
    }

    .notification-comment {
        font-size: 11px;
        color: #4a4a4a;
        margin-top: 2px;
    }

    .notification-time {
        font-size: 10px;
        color: #777;
        margin-top: 2px;
    }

    .notification-footer {
        padding: 6px;
        text-align: center;
        border-top: 1px solid #eee;
    }

    .view-all {
        color: var(--primary-color);
        font-weight: 500;
        font-size: 11px;
    }

    .mark-as-read {
        font-size: 10px;
        padding: 2px 6px;
        margin-left: 8px;
    }
</style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="/assets/images/logo.png" alt="DARA Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" data-translate="home">{{ __('messages.home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('features') }}" data-translate="features">{{ __('messages.features') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('statistics') }}" data-translate="statistics">{{ __('messages.statistics') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('support') }}" data-translate="support">{{ __('messages.support') }}</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}" data-translate="login">{{ __('messages.login') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}" data-translate="register">{{ __('messages.register') }}</a>
                        </li>
                    @endguest
                </ul>
            </div>
            <div class="d-flex align-items-center">
                @if(auth()->check())
                    <div class="notification-icon" id="notificationIcon">
                        <i class="bi bi-bell-fill" style="font-size: 1.2rem; color: #ffffff;"></i>
                        <span class="notification-counter pulse" id="notificationCounter">0</span>
                        <div class="notification-dropdown" id="notificationDropdown">
                            <div class="notification-header">
                                <h6 class="notification-title" data-translate="notifications">{{ __('messages.notifications') }}</h6>
                                <span class="mark-all-read" id="markAllRead" data-translate="mark_all_as_read">{{ __('messages.mark_all_as_read') }}</span>
                            </div>
                            <ul class="list-group list-group-flush" id="notificationList"></ul>
                            <div class="notification-footer">
                                <a href="{{ route('notifications.all') }}" class="view-all" data-translate="view_all">{{ __('messages.view_all') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="language-buttons">
                        <button class="language-button {{ app()->getLocale() === 'ar' ? 'active' : '' }}" onclick="changeLanguage('ar')" data-lang="ar">العربية</button>
                        <button class="language-button {{ app()->getLocale() === 'en' ? 'active' : '' }}" onclick="changeLanguage('en')" data-lang="en">English</button>
                    </div>
                    <span class="text-white ms-2">{{ Auth::user()->full_name ?? __('messages.user') }}</span>
                @else
                    <div class="language-buttons">
                        <button class="language-button {{ app()->getLocale() === 'ar' ? 'active' : '' }}" onclick="changeLanguage('ar')" data-lang="ar">العربية</button>
                        <button class="language-button {{ app()->getLocale() === 'en' ? 'active' : '' }}" onclick="changeLanguage('en')" data-lang="en">English</button>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    @if(auth()->check())
        <div class="sidebar {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" id="sidebar">
            <div class="sidebar-header">
                <img src="/assets/images/logo.png" alt="DARA Logo">
            </div>
            @if(auth()->user()->role_id == 2)
                <a class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" href="{{ route('dashboard.admin') }}" data-translate="admin_dashboard">{{ __('messages.admin_dashboard') }}</a>
                <a class="nav-link {{ request()->routeIs('profile.show') ? 'active' : '' }}" href="{{ route('profile.show') }}" data-translate="profile">{{ __('messages.profile') }}</a>
                <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}" data-translate="manage_users">{{ __('messages.manage_users') }}</a>
                <a class="nav-link {{ request()->routeIs('requests.index') ? 'active' : '' }}" href="{{ route('requests.index') }}" data-translate="request_status">{{ __('messages.request_status') }}</a>
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-translate="logout">{{ __('messages.logout') }}</a>
            @else
                <a class="nav-link {{ request()->routeIs('dashboard.user') ? 'active' : '' }}" href="{{ route('dashboard.user') }}" data-translate="user_dashboard">{{ __('messages.user_dashboard') }}</a>
                <a class="nav-link {{ request()->routeIs('profile.show') ? 'active' : '' }}" href="{{ route('profile.show') }}" data-translate="profile">{{ __('messages.profile') }}</a>
                <a class="nav-link {{ request()->routeIs('reports.create') ? 'active' : '' }}" href="{{ route('reports.create') }}" data-translate="new_damage_report">{{ __('messages.new_damage_report') }}</a>
                <a class="nav-link {{ request()->routeIs('requests.index') ? 'active' : '' }}" href="{{ route('requests.index') }}" data-translate="request_status">{{ __('messages.request_status') }}</a>
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-translate="logout">{{ __('messages.logout') }}</a>
            @endif
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <button class="sidebar-toggle {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" id="sidebarToggle">
            <i class="bi bi-x-lg"></i>
        </button>
    @endif

    <div class="main-content {{ auth()->check() && !request()->routeIs('home') && !request()->is('/') ? 'with-sidebar' : '' }}" id="mainContent">
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer py-4 bg-dark text-white text-center animate__animated animate__fadeInUp">
        <p class="mb-0" data-translate="all_rights_reserved">© 2025 DARA - {{ __('messages.all_rights_reserved') }}</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainContent = document.getElementById('mainContent');
    const notificationIcon = document.getElementById('notificationIcon');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationCounter = document.getElementById('notificationCounter');
    const notificationList = document.getElementById('notificationList');
    const markAllRead = document.getElementById('markAllRead');
    const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    let sidebarTimeout;

    // Initialize language from server
    let currentLocale = '{{ app()->getLocale() }}';
    const buttons = document.querySelectorAll('.language-button');

    // Load initial language and translations from server
    function loadInitialLanguage() {
        $.ajax({
            url: '{{ route("get-current-language") }}',
            method: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    currentLocale = response.locale;
                    document.documentElement.lang = response.locale;
                    document.documentElement.dir = response.locale === 'ar' ? 'rtl' : 'ltr';
                    localStorage.setItem('locale', response.locale);
                    window.translations = response.translations || window.translations;

                    // Update UI
                    updateLanguageUI();
                    adjustLayout();
                    startSidebarAutoHide();
                }
            },
            error: function(xhr) {
                console.error('Error loading initial language:', xhr.responseText);
            }
        });
    }

    // Update UI based on current language
    function updateLanguageUI() {
        const isRtl = currentLocale === 'ar';
        if (sidebar && isAuthenticated) {
            sidebar.classList.remove('rtl', 'ltr');
            sidebar.classList.add(isRtl ? 'rtl' : 'ltr');
            sidebar.style.display = 'block';
        } else if (sidebar) {
            sidebar.style.display = 'none';
        }

        if (sidebarToggle && isAuthenticated) {
            sidebarToggle.classList.remove('rtl', 'ltr');
            sidebarToggle.classList.add(isRtl ? 'rtl' : 'ltr');
            sidebarToggle.style.display = 'block';
            sidebarToggle.innerHTML = sidebar && !sidebar.classList.contains('hide')
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';
        } else if (sidebarToggle) {
            sidebarToggle.style.display = 'none';
        }

        buttons.forEach(button => {
            button.classList.toggle('active', button.dataset.lang === currentLocale);
        });

        document.querySelectorAll('[data-translate]').forEach(element => {
            const key = element.getAttribute('data-translate');
            if (window.translations[key]) {
                element.textContent = window.translations[key];
            }
        });

        if (markAllRead) {
            markAllRead.textContent = window.translations.mark_all_as_read;
        }
    }

    // Adjust layout based on sidebar state
    function adjustLayout() {
        if (!mainContent) return;
        const isHomePage = window.location.pathname === '/home' || window.location.pathname === '/';
        const isRtl = document.documentElement.dir === 'rtl';
        const sidebarWidth = window.innerWidth <= 768 ? 200 : 250;

        if (!isAuthenticated || (sidebar && sidebar.classList.contains('hide')) || isHomePage) {
            mainContent.classList.remove('with-sidebar');
            mainContent.style.paddingRight = '20px';
            mainContent.style.paddingLeft = '20px';
        } else {
            mainContent.classList.add('with-sidebar');
            if (isRtl) {
                mainContent.style.paddingRight = `${sidebarWidth + 20}px`;
                mainContent.style.paddingLeft = '20px';
            } else {
                mainContent.style.paddingLeft = `${sidebarWidth + 20}px`;
                mainContent.style.paddingRight = '20px';
            }
        }
    }

    // Auto-hide sidebar after 5 seconds if no interaction
    function startSidebarAutoHide() {
        if (sidebar && sidebarToggle && isAuthenticated && !sidebar.classList.contains('hide')) {
            clearTimeout(sidebarTimeout);
            sidebarTimeout = setTimeout(() => {
                if (!sidebar.classList.contains('interacted')) {
                    sidebar.classList.add('hide');
                    adjustLayout();
                    sidebarToggle.innerHTML = '<i class="bi bi-list"></i>';
                }
            }, 5000);
        }
    }

    const observer = new MutationObserver(adjustLayout);
    if (sidebar && isAuthenticated) {
        observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
    }

    if (sidebar && sidebarToggle && mainContent && isAuthenticated) {
        adjustLayout();

        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('hide');
            sidebar.classList.add('interacted');
            adjustLayout();
            sidebarToggle.innerHTML = sidebar.classList.contains('hide')
                ? '<i class="bi bi-list"></i>'
                : '<i class="bi bi-x-lg"></i>';
            clearTimeout(sidebarTimeout);
        });

        // Mark sidebar as interacted on hover or click
        sidebar.addEventListener('mouseenter', () => {
            sidebar.classList.add('interacted');
            clearTimeout(sidebarTimeout);
        });

        sidebar.addEventListener('click', () => {
            sidebar.classList.add('interacted');
            clearTimeout(sidebarTimeout);
        });

        document.addEventListener('click', function (event) {
            if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target) && !sidebar.classList.contains('hide')) {
                sidebar.classList.add('hide');
                adjustLayout();
                sidebarToggle.innerHTML = '<i class="bi bi-list"></i>';
                sidebar.classList.remove('interacted');
                startSidebarAutoHide();
            }
        });
    }

    window.addEventListener('resize', adjustLayout);
    window.addEventListener('popstate', adjustLayout);

    // JavaScript translations (fallback)
    window.translations = {
        home: "{{ __('messages.home') }}",
        features: "{{ __('messages.features') }}",
        news: "{{ __('messages.news') }}",
        statistics: "{{ __('messages.statistics') }}",
        support: "{{ __('messages.support') }}",
        login: "{{ __('messages.login') }}",
        register: "{{ __('messages.register') }}",
        notifications: "{{ __('messages.notifications') }}",
        mark_all_as_read: "{{ __('messages.mark_all_as_read') }}",
        view_all: "{{ __('messages.view_all') }}",
        profile: "{{ __('messages.profile') }}",
        logout: "{{ __('messages.logout') }}",
        admin_dashboard: "{{ __('messages.admin_dashboard') }}",
        manage_users: "{{ __('messages.manage_users') }}",
        request_status: "{{ __('messages.request_status') }}",
        user_dashboard: "{{ __('messages.user_dashboard') }}",
        new_damage_report: "{{ __('messages.new_damage_report') }}",
        gaza_damage_assessment_system: "{{ __('messages.gaza_damage_assessment_system') }}",
        advanced_platform_for_documenting_losses_and_reconstruction_support: "{{ __('messages.advanced_platform_for_documenting_losses_and_reconstruction_support') }}",
        system_features: "{{ __('messages.system_features') }}",
        accurate_documentation: "{{ __('messages.accurate_documentation') }}",
        record_damage_accurately_with_reliable_data: "{{ __('messages.record_damage_accurately_with_reliable_data') }}",
        advanced_analysis: "{{ __('messages.advanced_analysis') }}",
        analyze_data_for_loss_assessment_and_decisions: "{{ __('messages.analyze_data_for_loss_assessment_and_decisions') }}",
        high_security: "{{ __('messages.high_security') }}",
        protect_user_data_with_latest_encryption: "{{ __('messages.protect_user_data_with_latest_encryption') }}",
        latest_news: "{{ __('messages.latest_news') }}",
        read_more: "{{ __('messages.read_more') }}",
        view_all_news: "{{ __('messages.view_all_news') }}",
        zoom_in: "{{ __('messages.zoom_in') }}",
        facebook: "{{ __('messages.facebook') }}",
        instagram: "{{ __('messages.instagram') }}",
        telegram: "{{ __('messages.telegram') }}",
        mark_read: "{{ __('messages.mark_read') }}",
        no_action: "{{ __('messages.no_action') }}",
        undefined: "{{ __('messages.undefined') }}",
        load_error: "{{ __('messages.load_error') }}",
        language_change_error: "{{ __('messages.language_change_error') }}",
        action_login: "{{ __('messages.action_login') }}",
        action_profile_update: "{{ __('messages.action_profile_update') }}",
        action_change_full_name: "{{ __('messages.action_change_full_name') }}",
        action_change_phone_number: "{{ __('messages.action_change_phone_number') }}",
        action_change_location: "{{ __('messages.action_change_location') }}",
        action_change_password: "{{ __('messages.action_change_password') }}",
        action_request_pending: "{{ __('messages.action_request_pending') }}",
        action_request_accepted: "{{ __('messages.action_request_accepted') }}",
        action_request_rejected: "{{ __('messages.action_request_rejected') }}",
        action_request_unknown: "{{ __('messages.action_request_unknown') }}",
        all_rights_reserved: "{{ __('messages.all_rights_reserved') }}"
    };

    // Language change function
    window.changeLanguage = function(lang) {
        if (['ar', 'en'].includes(lang)) {
            $.ajax({
                url: '{{ route("change-language") }}',
                method: 'POST',
                data: {
                    lang: lang,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 'success') {
                        currentLocale = response.locale;
                        document.documentElement.lang = response.locale;
                        document.documentElement.dir = response.locale === 'ar' ? 'rtl' : 'ltr';
                        localStorage.setItem('locale', response.locale);
                        window.translations = response.translations || window.translations;

                        // Update UI
                        updateLanguageUI();
                        adjustLayout();
                        startSidebarAutoHide();

                        // Trigger custom event for other scripts
                        const languageChangedEvent = new CustomEvent('languageChanged', {
                            detail: {
                                locale: response.locale,
                                translations: window.translations
                            }
                        });
                        document.dispatchEvent(languageChangedEvent);
                    }
                },
                error: function(xhr) {
                    console.error('Error changing language:', xhr.responseText);
                    alert(window.translations.language_change_error || 'Failed to change language. Please try again.');
                }
            });
        }
    };

    // Load initial language on page load
    loadInitialLanguage();

    // Notification functions
    function loadNotifications() {
        if (notificationIcon && notificationCounter && notificationList && isAuthenticated) {
            $.ajax({
                url: '{{ route("notifications.index") }}',
                method: 'GET',
                data: { limit: 10, unread_only: true },
                success: function(response) {
                    notificationCounter.textContent = response.unread_count || 0;
                    notificationCounter.style.display = response.unread_count > 0 ? 'flex' : 'none';
                    notificationList.innerHTML = '';
                    if (response.notifications && response.notifications.length > 0) {
                        $.each(response.notifications, function(index, notification) {
                            const isUnread = notification.is_read === 0;
                            let actionData;
                            try {
                                actionData = JSON.parse(notification.action);
                            } catch (e) {
                                actionData = { key: 'action_request_unknown', params: {} };
                            }
                            const actionKey = actionData.key || 'action_request_unknown';
                            const params = actionData.params || {};
                            const comment = params.comment || null;

                            let actionText = window.translations[actionKey] || window.translations.no_action;
                            actionText = actionText.replace(/:(\w+)/g, (match, placeholder) => params[placeholder] || match);

                            const requestId = params.request_id || null;
                            let link = requestId ? `<a href="{{ url('requests') }}/${requestId}" target="_blank">${actionText}</a>` : actionText;

                            let iconClass = 'bi-bell';
                            switch (actionKey) {
                                case 'action_request_pending':
                                    iconClass = 'bi-hourglass-split';
                                    break;
                                case 'action_request_accepted':
                                    iconClass = 'bi-check-circle';
                                    break;
                                case 'action_request_rejected':
                                    iconClass = 'bi-x-circle';
                                    break;
                                case 'action_request_unknown':
                                    iconClass = 'bi-question-circle';
                                    break;
                                case 'action_login':
                                    iconClass = 'bi-box-arrow-in-right';
                                    break;
                                case 'action_change_full_name':
                                    iconClass = 'bi-person';
                                    break;
                                case 'action_change_phone_number':
                                    iconClass = 'bi-telephone';
                                    break;
                                case 'action_change_location':
                                    iconClass = 'bi-geo-alt';
                                    break;
                                case 'action_change_password':
                                    iconClass = 'bi-lock';
                                    break;
                                case 'action_profile_update':
                                    iconClass = 'bi-person-check';
                                    break;
                                default:
                                    iconClass = 'bi-bell';
                            }

                            const locale = currentLocale;
                            const time = notification.timestamp ? new Date(notification.timestamp).toLocaleString(locale === 'ar' ? 'ar-EG' : 'en-US', {
                                year: 'numeric',
                                month: 'numeric',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            }) : window.translations.not_available;

                            const commentHtml = comment ? `<div class="notification-comment">${comment}</div>` : '';

                            notificationList.innerHTML += `
                                <li class="notification-item ${isUnread ? 'unread' : ''}">
                                    <div class="notification-content">
                                        <i class="bi ${isUnread ? iconClass + '-fill' : iconClass} notification-icon"></i>
                                        <div class="notification-text">
                                            <span>${link}</span>
                                            ${commentHtml}
                                            <div class="notification-time">${time}</div>
                                        </div>
                                        ${isUnread ? '<button class="btn btn-sm btn-outline-primary mark-as-read float-start" data-id="' + (notification.log_id || '') + '">' + window.translations.mark_read + '</button>' : ''}
                                    </div>
                                </li>
                            `;
                        });
                    } else {
                        notificationList.innerHTML = '<li class="notification-item">' + window.translations.no_notifications + '</li>';
                    }
                },
                error: function(xhr) {
                    console.error('Error loading notifications:', xhr.responseText);
                    notificationCounter.textContent = '0';
                    notificationCounter.style.display = 'none';
                    notificationList.innerHTML = '<li class="notification-item">' + window.translations.load_error + '</li>';
                }
            });
        }
    }

    if (notificationIcon && notificationDropdown && isAuthenticated) {
        notificationIcon.addEventListener('click', function(e) {
            e.preventDefault();
            notificationDropdown.classList.toggle('show');
            if (notificationDropdown.classList.contains('show')) {
                loadNotifications();
            }
        });
        document.addEventListener('click', function(e) {
            if (!notificationIcon.contains(e.target) && !notificationDropdown.contains(e.target)) {
                notificationDropdown.classList.remove('show');
            }
        });
    }

    $(document).on('click', '.mark-as-read', function() {
        let logId = $(this).data('id');
        if (logId && isAuthenticated) {
            $.ajax({
                url: '{{ route("notifications.read") }}',
                method: 'POST',
                data: { log_id: logId, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    loadNotifications();
                },
                error: function(xhr) {
                    console.error('Error marking as read:', xhr.responseText);
                }
            });
        }
    });

    if (markAllRead && isAuthenticated) {
        markAllRead.addEventListener('click', function() {
            $.ajax({
                url: '{{ route("notifications.read.all") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    loadNotifications();
                },
                error: function(xhr) {
                    console.error('Error marking all as read:', xhr.responseText);
                }
            });
        });
    }

    if (notificationIcon && isAuthenticated) {
        loadNotifications();
        setInterval(loadNotifications, 60000);
    }

    const viewAll = document.querySelector('.view-all');
    if (viewAll && isAuthenticated) {
        viewAll.addEventListener('click', function(e) {
            e.preventDefault();
            window.open('{{ route('notifications.all') }}', '_blank');
        });
    }
});
    </script>
    @stack('scripts')
    @yield('chart-script')
</body>
</html>
