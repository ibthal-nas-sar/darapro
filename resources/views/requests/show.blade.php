@extends('layouts.app')

@section('title', __('messages.request_details'))

@section('styles')
    <style>
        /* General background and font settings */
        body {
            background-color: #f4f6f9;
            font-family: 'Tajawal', sans-serif;
            direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Card header */
        .card-header {
            background: linear-gradient(135deg, #2E86AB, #4ECDC4);
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 1.5rem;
            font-size: 1.4rem;
            font-weight: 700;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }

        /* Card body */
        .card-body {
            padding: 2rem;
        }

        /* Detail item styling */
        .detail-item {
            margin-bottom: 1.25rem;
            padding: 0.75rem;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .detail-item:hover {
            background-color: #f8f9fa;
        }

        .detail-item strong {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1e3a8a;
            display: block;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-item span {
            font-size: 1.1rem;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Status badge */
        .badge {
            font-size: 0.95rem;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            transition: transform 0.2s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }

        .bg-success { background-color: #28a745; color: #fff; }
        .bg-warning { background-color: #ffc107; color: #212529; }
        .bg-danger { background-color: #dc3545; color: #fff; }

        /* Rejection reason */
        .rejection-reason {
            background: #fef2f2;
            color: #b91c1c;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1.5rem;
            font-weight: 500;
            border-left: 4px solid #dc3545;
        }

        /* Detail section */
        .detail-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #ced4da;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .detail-section h6 {
            color: #1e3a8a;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 1.25rem;
            border-bottom: 2px solid #2E86AB;
            padding-bottom: 0.5rem;
        }

        /* Action buttons */
        .action-buttons .btn {
            background-color: #2E86AB;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-size: 0.9rem;
            color: white;
            transition: background-color 0.3s ease, transform 0.2s ease;
            min-width: 120px; /* Match Delete button size */
            text-align: center;
            margin: 0.25rem;
        }

        .action-buttons .btn:hover {
            background-color: #4ECDC4;
            transform: translateY(-2px);
        }

        .action-buttons .btn-outline-danger {
            background-color: transparent;
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .action-buttons .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        .action-buttons .btn-outline-primary {
            background-color: transparent;
            border: 1px solid #2E86AB;
            color: #2E86AB;
        }

        .action-buttons .btn-outline-primary:hover {
            background-color: #4ECDC4;
            color: white;
            border-color: #4ECDC4;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1.5rem;
            }

            .card-header {
                font-size: 1.2rem;
                padding: 1.25rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .detail-item strong {
                font-size: 1.1rem;
            }

            .detail-item span {
                font-size: 1rem;
            }

            .action-buttons .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0" data-translate="request_details">{{ __('messages.request_details') }} #{{ $request->request_id }}</h5>
                    </div>
                    <div class="card-body">
                        <!-- Full Name -->
                        <div class="detail-item">
                            <strong data-translate="full_name">{{ __('messages.full_name') }}</strong>
                            <span>{{ $request->report->full_name ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- ID Number -->
                        <div class="detail-item">
                            <strong data-translate="id_number">{{ __('messages.id_number') }}</strong>
                            <span>{{ $request->report->id_number ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- Phone Number -->
                        <div class="detail-item">
                            <strong data-translate="phone_number">{{ __('messages.phone_number') }}</strong>
                            <span>{{ $request->report->phone_number ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- Address -->
                        <div class="detail-item">
                            <strong data-translate="address">{{ __('messages.address') }}</strong>
                            <span>{{ $request->report->address ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- Sector Type -->
                        <div class="detail-item">
                            <strong data-translate="sector_type">{{ __('messages.sector_type') }}</strong>
                            <span>{{ $request->report->sector->sector_name ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- Request Purpose -->
                        <div class="detail-item">
                            <strong data-translate="request_purpose">{{ __('messages.request_purpose') }}</strong>
                            <span>{{ $request->report->category->category_id == 1 ? __('messages.private') : ($request->report->category->category_id == 2 ? __('messages.government') : __('messages.not_specified')) }}</span>
                        </div>
                        <!-- Damage Date -->
                        <div class="detail-item">
                            <strong data-translate="damage_date">{{ __('messages.damage_date') }}</strong>
                            <span>{{ $request->report->damage_date ? \Carbon\Carbon::parse($request->report->damage_date)->format('Y-m-d') : __('messages.not_specified') }}</span>
                        </div>
                        <!-- Description -->
                        <div class="detail-item">
                            <strong data-translate="description">{{ __('messages.description') }}</strong>
                            <span>{{ $request->report->description_r ?? __('messages.not_specified') }}</span>
                        </div>
                        <!-- Status -->
                        <div class="detail-item">
                            <strong data-translate="status">{{ __('messages.status') }}</strong>
                            <span class="badge bg-{{ $request->status->status_name === 'Approved' ? 'success' : ($request->status->status_name === 'Pending' ? 'warning' : 'danger') }}">
                                {{ __('messages.' . strtolower($request->status->status_name)) }}
                            </span>
                        </div>
                        <!-- Rejection Reason -->
                        @if($request->status->status_name === 'Rejected' && $request->rejection_reason)
                            <div class="rejection-reason">
                                <strong data-translate="rejection_reason">{{ __('messages.rejection_reason') }}</strong>
                                <span>{{ $request->rejection_reason }}</span>
                            </div>
                        @endif

                        <!-- Admin-only Report Details Section -->
                        @if(auth()->check() && auth()->user()->role_id == 2)
                            <div class="detail-section">
                                <h6 data-translate="report_details">{{ __('messages.report_details') }}</h6>
                                @if($request->report->category->category_id == 1)
                                    <!-- Private Sector -->
                                    @if($request->report->sector->sector_id == 9) <!-- Residential -->
                                        @if($request->report->damagedHouses)
                                            <div class="detail-item">
                                                <strong data-translate="person_name">{{ __('messages.person_name') }}</strong>
                                                <span>{{ $request->report->damagedHouses->person_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="id_number">{{ __('messages.id_number') }}</strong>
                                                <span>{{ $request->report->damagedHouses->ID_number ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="phone_number">{{ __('messages.phone_number') }}</strong>
                                                <span>{{ $request->report->damagedHouses->phone_number ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->damagedHouses->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="damage_status">{{ __('messages.damage_status') }}</strong>
                                                <span>{{ $request->report->damagedHouses->damage_status ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_damaged_houses_data">{{ __('messages.no_damaged_houses_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 12) <!-- Industrial -->
                                        @if($request->report->industrialFacilities)
                                            <div class="detail-item">
                                                <strong data-translate="facility_name">{{ __('messages.facility_name') }}</strong>
                                                <span>{{ $request->report->industrialFacilities->facility_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="industrial_sector">{{ __('messages.industrial_sector') }}</strong>
                                                <span>{{ $request->report->industrialFacilities->industrial_sector ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->industrialFacilities->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="type_of_damage">{{ __('messages.type_of_damage') }}</strong>
                                                <span>{{ $request->report->industrialFacilities->type_of_damage ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_industrial_facilities_data">{{ __('messages.no_industrial_facilities_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 16) <!-- Humanitarian -->
                                        @if($request->report->martyrs)
                                            <div class="detail-item">
                                                <strong data-translate="martyr_name">{{ __('messages.martyr_name') }}</strong>
                                                <span>{{ $request->report->martyrs->martyrs_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="id_number">{{ __('messages.id_number') }}</strong>
                                                <span>{{ $request->report->martyrs->id_number_martyrs ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="birth_date">{{ __('messages.birth_date') }}</strong>
                                                <span>{{ $request->report->martyrs->birth_date ? \Carbon\Carbon::parse($request->report->martyrs->birth_date)->format('Y-m-d') : __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="gender">{{ __('messages.gender') }}</strong>
                                                <span>{{ $request->report->martyrs->gender == 'm' ? __('messages.male') : __('messages.female') }}</span>
                                            </div>
                                        @elseif($request->report->displacedPersons)
                                            <div class="detail-item">
                                                <strong data-translate="head_name">{{ __('messages.head_name') }}</strong>
                                                <span>{{ $request->report->displacedPersons->head_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="head_id_number">{{ __('messages.head_id_number') }}</strong>
                                                <span>{{ $request->report->displacedPersons->head_id_number ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="relation_to_head">{{ __('messages.relation_to_head') }}</strong>
                                                <span>{{ $request->report->displacedPersons->relation_to_head ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="individual_name">{{ __('messages.individual_name') }}</strong>
                                                <span>{{ $request->report->displacedPersons->individual_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="individual_id_number">{{ __('messages.individual_id_number') }}</strong>
                                                <span>{{ $request->report->displacedPersons->individual_id_number ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="birth_date">{{ __('messages.birth_date') }}</strong>
                                                <span>{{ $request->report->displacedPersons->birth_date ? \Carbon\Carbon::parse($request->report->displacedPersons->birth_date)->format('Y-m-d') : __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="age">{{ __('messages.age') }}</strong>
                                                <span>{{ $request->report->displacedPersons->age ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="phone_number">{{ __('messages.phone_number') }}</strong>
                                                <span>{{ $request->report->displacedPersons->phone_number ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="gender">{{ __('messages.gender') }}</strong>
                                                <span>{{ $request->report->displacedPersons->gender == 'male' ? __('messages.male') : __('messages.female') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="presence_status">{{ __('messages.presence_status') }}</strong>
                                                <span>{{ $request->report->displacedPersons->presence_status == 'present' ? __('messages.present') : __('messages.absent') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="displaced_from">{{ __('messages.displaced_from') }}</strong>
                                                <span>{{ $request->report->displacedPersons->displaced_from ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @elseif($request->report->missingPersons)
                                            <div class="detail-item">
                                                <strong data-translate="missing_person_name">{{ __('messages.missing_person_name') }}</strong>
                                                <span>{{ $request->report->missingPersons->MissingPersons_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="date_of_loss">{{ __('messages.date_of_loss') }}</strong>
                                                <span>{{ $request->report->missingPersons->date_of_loss ? \Carbon\Carbon::parse($request->report->missingPersons->date_of_loss)->format('Y-m-d') : __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="age">{{ __('messages.age') }}</strong>
                                                <span>{{ $request->report->missingPersons->age ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="place_of_loss">{{ __('messages.place_of_loss') }}</strong>
                                                <span>{{ $request->report->missingPersons->place_of_loss ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_humanitarian_data">{{ __('messages.no_humanitarian_data') }}</p>
                                        @endif
                                    @endif
                                @elseif($request->report->category->category_id == 2)
                                    <!-- Government Sector -->
                                    @if($request->report->sector->sector_id == 11) <!-- Educational -->
                                        @if($request->report->educationalFacilities)
                                            <div class="detail-item">
                                                <strong data-translate="educational_facility_name">{{ __('messages.educational_facility_name') }}</strong>
                                                <span>{{ $request->report->educationalFacilities->Educational_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="address">{{ __('messages.address') }}</strong>
                                                <span>{{ $request->report->educationalFacilities->address ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="damage_status">{{ __('messages.damage_status') }}</strong>
                                                <span>{{ $request->report->educationalFacilities->damage_status ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="additional_details">{{ __('messages.additional_details') }}</strong>
                                                <span>{{ $request->report->educationalFacilities->additional_details ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_educational_facilities_data">{{ __('messages.no_educational_facilities_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 10) <!-- Health -->
                                        @if($request->report->healthFacilities)
                                            <div class="detail-item">
                                                <strong data-translate="health_facility_name">{{ __('messages.health_facility_name') }}</strong>
                                                <span>{{ $request->report->healthFacilities->health_facility_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="health_facility_type">{{ __('messages.health_facility_type') }}</strong>
                                                <span>{{ $request->report->healthFacilities->health_facility_type ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="address">{{ __('messages.address') }}</strong>
                                                <span>{{ $request->report->healthFacilities->address ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="status_health">{{ __('messages.status_health') }}</strong>
                                                <span>{{ $request->report->healthFacilities->status_health ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_health_facilities_data">{{ __('messages.no_health_facilities_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 13) <!-- Entertainment -->
                                        @if($request->report->entertainmentSector)
                                            <div class="detail-item">
                                                <strong data-translate="facility_name">{{ __('messages.facility_name') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->facility_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="facility_type">{{ __('messages.facility_type') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->facility_type ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="damage_type">{{ __('messages.damage_type') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->damage_type ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="geo_location">{{ __('messages.geo_location') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->geo_location ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="description">{{ __('messages.description') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->description_entertainment ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="status_entertainment">{{ __('messages.status_entertainment') }}</strong>
                                                <span>{{ $request->report->entertainmentSector->status_entertainment ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_entertainment_sector_data">{{ __('messages.no_entertainment_sector_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 15) <!-- Religious -->
                                        @if($request->report->mosques)
                                            <div class="detail-item">
                                                <strong data-translate="mosque_name">{{ __('messages.mosque_name') }}</strong>
                                                <span>{{ $request->report->mosques->mosque_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->mosques->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="address">{{ __('messages.address') }}</strong>
                                                <span>{{ $request->report->mosques->address ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="status">{{ __('messages.status') }}</strong>
                                                <span>{{ $request->report->mosques->status ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="area">{{ __('messages.area') }}</strong>
                                                <span>{{ $request->report->mosques->area ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="number_of_floors">{{ __('messages.number_of_floors') }}</strong>
                                                <span>{{ $request->report->mosques->number_of_floors ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="estimated_cost">{{ __('messages.estimated_cost') }}</strong>
                                                <span>{{ $request->report->mosques->estimated_cost ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @elseif($request->report->churches)
                                            <div class="detail-item">
                                                <strong data-translate="church_name">{{ __('messages.church_name') }}</strong>
                                                <span>{{ $request->report->churches->church_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->churches->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="address">{{ __('messages.address') }}</strong>
                                                <span>{{ $request->report->churches->address ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="status_ch">{{ __('messages.status_ch') }}</strong>
                                                <span>{{ $request->report->churches->status_ch ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="description">{{ __('messages.description') }}</strong>
                                                <span>{{ $request->report->churches->description_ch ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="notes">{{ __('messages.notes') }}</strong>
                                                <span>{{ $request->report->churches->notes ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @elseif($request->report->cemetery)
                                            <div class="detail-item">
                                                <strong data-translate="cemetery_name">{{ __('messages.cemetery_name') }}</strong>
                                                <span>{{ $request->report->cemetery->cemetery_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->cemetery->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="location_details">{{ __('messages.location_details') }}</strong>
                                                <span>{{ $request->report->cemetery->location_details ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="damage_status">{{ __('messages.damage_status') }}</strong>
                                                <span>{{ $request->report->cemetery->damage_status ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_religious_data">{{ __('messages.no_religious_data') }}</p>
                                        @endif
                                    @elseif($request->report->sector->sector_id == 14) <!-- Security -->
                                        @if($request->report->facilities)
                                            <div class="detail-item">
                                                <strong data-translate="facility_name">{{ __('messages.facility_name') }}</strong>
                                                <span>{{ $request->report->facilities->Facilities_name ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="governorate">{{ __('messages.governorate') }}</strong>
                                                <span>{{ $request->report->facilities->governorate ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="facility_type">{{ __('messages.facility_type') }}</strong>
                                                <span>{{ $request->report->facilities->type_Facilities ?? __('messages.not_specified') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <strong data-translate="damage_status">{{ __('messages.damage_status') }}</strong>
                                                <span>{{ $request->report->facilities->damage_status ?? __('messages.not_specified') }}</span>
                                            </div>
                                        @else
                                            <p class="text-muted" data-translate="no_security_facilities_data">{{ __('messages.no_security_facilities_data') }}</p>
                                        @endif
                                    @endif
                                @else
                                    <p class="text-muted" data-translate="no_additional_data">{{ __('messages.no_additional_data') }}</p>
                                @endif
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="action-buttons mt-4 d-flex justify-content-end flex-wrap gap-2">
                            <a href="{{ route('requests.index') }}" class="btn btn-outline-primary btn-sm" data-translate="back">{{ __('messages.back') }}</a>
                            <form action="{{ route('requests.destroy', $request->request_id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ __('messages.confirm_delete', ['id' => $request->request_id]) }}')" data-translate="delete">{{ __('messages.delete') }}</button>
                            </form>
                            @if(auth()->check() && auth()->user()->role_id == 2)
                                <a href="{{ route('requests.edit', $request->request_id) }}" class="btn btn-outline-primary btn-sm" data-translate="edit">{{ __('messages.edit') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                document.querySelector('.card-header').style.textAlign = e.detail.locale === 'ar' ? 'right' : 'left';
            });

            // Trigger initial translation update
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
    </script>
@endsection
