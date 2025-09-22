<DOCUMENT filename="user.blade.php">
@extends('layouts.app')

// @section('title', 'لوحة تحكم المستخدم')
@section('title', __('messages.User_Control_Panel'))


@section('content')
    <div class="row" style="background: url('/assets/images/dashboard_bg.jpg') no-repeat center center/cover; position: relative; min-height: 300px; padding: 20px;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 0;"></div>

        <!-- بطاقة إحصائيات: عدد أفراد الأسرة -->
        <div class="col-md-4">
            <div class="stat-card" style="position: relative; z-index: 1;">
                <i class="bi bi-house-door icon"></i>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3); margin-top: 10px;">
                    <div class="title" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);" data-translate="family_members">
                        {{ __('messages.family_members') }}
                    </div>
                </div>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3);">
                    <div class="count" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);">2</div>
                </div>
            </div>
        </div>

        <!-- بطاقة إحصائيات: الموقع -->
        <div class="col-md-4">
            <div class="stat-card" style="position: relative; z-index: 1;">
                <i class="bi bi-geo-alt icon"></i>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3); margin-top: 10px;">
                    <div class="title" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);" data-translate="location">
                        {{ __('messages.location') }}
                    </div>
                </div>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3);">
                    <div class="count" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);">{{ $user->location ?? __('messages.not_available') }}</div>
                </div>
            </div>
        </div>

        <!-- بطاقة إحصائيات: رقم الهاتف -->
        <div class="col-md-4">
            <div class="stat-card" style="position: relative; z-index: 1;">
                <i class="bi bi-telephone icon"></i>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3); margin-top: 10px;">
                    <div class="title" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);" data-translate="phone_number">
                        {{ __('messages.phone_number') }}
                    </div>
                </div>
                <div class="stat-box" style="border: 2px solid #fff; padding: 10px; border-radius: 5px; background: rgba(0, 0, 0, 0.3);">
                    <div class="count" style="color: #fff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);">{{ $user->phone_number ?? __('messages.not_available') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- بيانات المستخدم -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0" style="color: #fff; text-shadow: 2px 2px 4px #003087, 0 0 1em #003087, 0 0 0.2em #003087;" data-translate="user_info">
                {{ __('messages.user_info') }}
            </h5>
        </div>
        <div class="card-body" style="background: rgba(255, 255, 255, 0.9);">
            <p><strong style="color: #333;" data-translate="full_name">{{ __('messages.full_name') }}:</strong> 
               <span style="color: #333; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);">{{ $user->full_name }}</span></p>

            <p><strong style="color: #333;" data-translate="id_number">{{ __('messages.id_number') }}:</strong> 
               <span style="color: #333; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);">{{ $user->id_number }}</span></p>

            <p><strong style="color: #333;" data-translate="location">{{ __('messages.location') }}:</strong> 
               <span style="color: #333; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);">{{ $user->location }}</span></p>
        </div>
    </div>
@endsection


@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .stat-card .icon {
            font-size: 2rem;
            color: #003087;
            margin-bottom: 10px;
        }
        .stat-box {
            margin: 5px 0;
        }
        .stat-card .count {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .stat-card .title {
            font-size: 1rem;
        }
        .stat-card:hover {
            transform: scale(1.05);
        }
        .row {
            position: relative;
            overflow: hidden;
        }
        .card-body p {
            color: #333;
        }
        .card-header h5 {
            color: #fff;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // إعادة تهيئة الـ Dropdown عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function () {
            const userDropdown = document.querySelector('.user-dropdown #userDropdown');
            if (userDropdown) {
                userDropdown.addEventListener('click', function (e) {
                    e.preventDefault();
                    const dropdown = new bootstrap.Dropdown(userDropdown);
                    dropdown.toggle();
                });
            }
        });

        // إعادة تهيئة الـ Dropdown عند تحديث المحتوى
        document.addEventListener('contentUpdated', function () {
            const userDropdown = document.querySelector('.user-dropdown #userDropdown');
            if (userDropdown) {
                userDropdown.addEventListener('click', function (e) {
                    e.preventDefault();
                    const dropdown = new bootstrap.Dropdown(userDropdown);
                    dropdown.toggle();
                });
            }
        });
    </script>
@endpush
</DOCUMENT>
