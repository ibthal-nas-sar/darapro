@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-center mb-4" data-translate="report_form_title">{{ __('messages.report_form_title') }}</h1>
        <div id="alertContainer" class="mb-4" style="display: none;"></div>

        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
            @csrf

            <div class="row">
                <!-- معلومات المبلغ -->
                <div class="col-md-6 mb-3">
                    <label for="full_name" class="form-label required-field" data-translate="full_name">{{ __('messages.full_name') }}</label>
                    <input type="text" class="form-control" id="full_name" name="full_name"
                           value="{{ old('full_name', auth()->user()->full_name ?? '') }}" required readonly>
                    @error('full_name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="id_number" class="form-label required-field" data-translate="id_number_9">{{ __('messages.id_number_9') }}</label>
                    <input type="number" class="form-control" id="id_number" name="id_number"
                           value="{{ old('id_number', auth()->user()->id_number ?? '') }}"
                           maxlength="9"
                           pattern="[0-9]{9}"
                           title="{{ __('messages.must_be_9_digits') }}"
                           required
                           readonly
                           oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                    @error('id_number')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="phone_number" class="form-label required-field" data-translate="phone_number_9">{{ __('messages.phone_number_9') }}</label>
                    <input type="number" class="form-control" id="phone_number" name="phone_number"
                           value="{{ old('phone_number', auth()->user()->phone_number ?? '') }}"
                           maxlength="9"
                           pattern="[0-9]{9}"
                           title="{{ __('messages.must_be_9_digits') }}"
                           required
                           readonly
                           oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                    @error('phone_number')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="address" class="form-label required-field" data-translate="address">{{ __('messages.address') }}</label>
                    <input type="text" class="form-control" id="address" name="address"
                           value="{{ old('address', auth()->user()->location ?? '') }}" required>
                    @error('address')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- تاريخ الضرر -->
                <div class="col-md-6 mb-3">
                    <label for="damage_date" class="form-label" data-translate="damage_date">{{ __('messages.damage_date') }}</label>
                    <input type="date" class="form-control" id="damage_date" name="damage_date"
                           value="{{ old('damage_date') ?? date('Y-m-d') }}">
                    @error('damage_date')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- اختيار القطاع الرئيسي -->
                <div class="mb-3">
                    <label for="category_id" class="form-label required-field" data-translate="main_category">{{ __('messages.main_category') }}</label>
                    <select class="form-select" id="category_id" name="category_id" required onchange="updateSubcategories()">
    <option value="" data-translate="choose_main_category">{{ __('messages.choose_main_category') }}</option>
    @foreach ($categories as $category)
        <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }} data-translate="category_{{ $category->category_id }}">
            {{ __('messages.category_' . $category->category_id) }}
        </option>
    @endforeach
</select>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- القطاع الخاص -->
                <div id="private_div" style="display: none;">
                    <div class="mb-3">
                        <label for="private_subcategory" class="form-label required-field" data-translate="private_subcategory">{{ __('messages.private_subcategory') }}</label>
                        <select class="form-select" id="private_subcategory" name="private_subcategory" required onchange="updatePrivateFields()">
                            <option value="" data-translate="choose_subcategory">{{ __('messages.choose_subcategory') }}</option>
                            <option value="residential" {{ old('private_subcategory') == 'residential' ? 'selected' : '' }} data-translate="residential">{{ __('messages.residential') }}</option>
                            <option value="industrial"  {{ old('private_subcategory') == 'industrial'  ? 'selected' : '' }} data-translate="industrial">{{ __('messages.industrial') }}</option>
                            <option value="humanitarian" {{ old('private_subcategory') == 'humanitarian' ? 'selected' : '' }} data-translate="humanitarian">{{ __('messages.humanitarian') }}</option>
                        </select>
                        @error('private_subcategory')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- القسم السكني -->
                    <div id="residential_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="person_name" class="form-label" data-translate="person_name">{{ __('messages.person_name') }}</label>
                            <input type="text" class="form-control" id="person_name" name="person_name" value="{{ old('person_name') }}">
                            @error('person_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ID_number" class="form-label" data-translate="id_number">{{ __('messages.id_number') }}</label>
                            <input type="number" class="form-control" id="ID_number" name="ID_number"
                                   maxlength="9"
                                   pattern="[0-9]{9}"
                                   title="{{ __('messages.must_be_9_digits') }}"
                                   oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                            @error('ID_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone_number_res" class="form-label" data-translate="mobile_number">{{ __('messages.mobile_number') }}</label>
                            <input type="number" class="form-control" id="phone_number_res" name="phone_number_res"
                                   maxlength="9" pattern="[0-9]{9}" title="{{ __('messages.must_be_9_digits') }}"
                                   oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');"
                                   value="{{ old('phone_number_res') }}">
                            @error('phone_number_res')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="residential_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="residential_governorate" name="residential_governorate" value="{{ old('residential_governorate') }}">
                            @error('residential_governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="damage_status_hou" class="form-label" data-translate="damage_status">{{ __('messages.damage_status') }}</label>
                            <select class="form-select" id="damage_status" name="damage_status_hou">
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                <option value="{{ __('messages.partial_raw') }}" {{ old('damage_status_hou') == __('messages.partial_raw') ? 'selected' : '' }} data-translate="partial">{{ __('messages.partial') }}</option>
                                <option value="{{ __('messages.severe_raw') }}"  {{ old('damage_status_hou') == __('messages.severe_raw')  ? 'selected' : '' }} data-translate="severe">{{ __('messages.severe') }}</option>
                                <option value="{{ __('messages.total_raw') }}"   {{ old('damage_status_hou') == __('messages.total_raw')   ? 'selected' : '' }} data-translate="total">{{ __('messages.total') }}</option>
                            </select>
                            @error('damage_status_hou')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- القسم الصناعي -->
                    <div id="industrial_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="industrial_name" class="form-label" data-translate="industrial_name">{{ __('messages.industrial_name') }}</label>
                            <input type="text" class="form-control" id="industrial_name" name="industrial_name" value="{{ old('industrial_name') }}">
                            @error('industrial_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="industrial_sector" class="form-label" data-translate="industrial_sector">{{ __('messages.industrial_sector') }}</label>
                            <input type="text" class="form-control" id="industrial_sector" name="industrial_sector" value="{{ old('industrial_sector') }}">
                            @error('industrial_sector')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="industrial_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="industrial_governorate" name="industrial_governorate" value="{{ old('industrial_governorate') }}">
                            @error('industrial_governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="type_of_damage" class="form-label" data-translate="damage_status">{{ __('messages.damage_status') }}</label>
                            <select class="form-select" id="type_of_damage" name="type_of_damage">
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>

                                <option value="{{ __('messages.partial_destruction_raw') }}" {{ old('type_of_damage') == __('messages.partial_destruction_raw') ? 'selected' : '' }} data-translate="partial_destruction">{{ __('messages.partial_destruction') }}</option>
                                <option value="{{ __('messages.total_damage_raw') }}"   {{ old('type_of_damage') == __('messages.total_damage_raw')   ? 'selected' : '' }} data-translate="total_damage">{{ __('messages.total_damage') }}</option>
                            </select>
                            @error('type_of_damage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- القسم الإنساني -->
                    <div id="humanitarian_div" style="display: none;">
                        <div class="mb-3">
                            <label for="humanitarian_subcategory" class="form-label" data-translate="humanitarian_subcategory">{{ __('messages.humanitarian_subcategory') }}</label>
                            <select class="form-select" id="humanitarian_subcategory" name="humanitarian_subcategory" onchange="updateHumanitarianFields()">
                                <option value="" data-translate="choose_subcategory">{{ __('messages.choose_subcategory') }}</option>
                                <option value="martyrs"   {{ old('humanitarian_subcategory') == 'martyrs'   ? 'selected' : '' }} data-translate="martyrs">{{ __('messages.martyrs') }}</option>
                                <option value="displaced" {{ old('humanitarian_subcategory') == 'displaced' ? 'selected' : '' }} data-translate="displaced">{{ __('messages.displaced') }}</option>
                                <option value="missing"   {{ old('humanitarian_subcategory') == 'missing'   ? 'selected' : '' }} data-translate="missing">{{ __('messages.missing') }}</option>
                            </select>
                            @error('humanitarian_subcategory')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- شهداء -->
                        <div id="martyrs_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="martyr_id_number" class="form-label" data-translate="martyr_id_number">{{ __('messages.martyr_id_number') }}</label>
                                <input type="number" class="form-control" id="martyr_id_number" name="martyr_id_number"
                                       maxlength="9" pattern="[0-9]{9}" title="{{ __('messages.must_be_9_digits') }}"
                                       oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                                @error('martyr_id_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="martyr_name" class="form-label" data-translate="martyr_name">{{ __('messages.martyr_name') }}</label>
                                <input type="text" class="form-control" id="martyr_name" name="martyr_name" value="{{ old('martyr_name') }}">
                                @error('martyr_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="martyr_birth_date" class="form-label" data-translate="birth_date">{{ __('messages.birth_date') }}</label>
                                <input type="date" class="form-control" id="martyr_birth_date" name="martyr_birth_date" value="{{ old('martyr_birth_date') }}">
                                @error('martyr_birth_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="martyr_gender" class="form-label" data-translate="gender">{{ __('messages.gender') }}</label>
                                <select class="form-select" id="martyr_gender" name="martyr_gender">
                                    <option value="" data-translate="choose_gender">{{ __('messages.choose_gender') }}</option>
                                    <option value="m" {{ old('martyr_gender') == 'm' ? 'selected' : '' }} data-translate="male">{{ __('messages.male') }}</option>
                                    <option value="f" {{ old('martyr_gender') == 'f' ? 'selected' : '' }} data-translate="female">{{ __('messages.female') }}</option>
                                </select>
                                @error('martyr_gender')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- نازحون -->
                        <div id="displaced_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="head_id_number" class="form-label" data-translate="head_id_number">{{ __('messages.head_id_number') }}</label>
                                <input type="number" class="form-control" id="head_id_number" name="head_id_number"
                                       maxlength="9" pattern="[0-9]{9}" title="{{ __('messages.must_be_9_digits') }}"
                                       oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                                @error('head_id_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="head_name" class="form-label" data-translate="head_name">{{ __('messages.head_name') }}</label>
                                <input type="text" class="form-control" id="head_name" name="head_name" value="{{ old('head_name') }}">
                                @error('head_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="relation_to_head" class="form-label" data-translate="relation_to_head">{{ __('messages.relation_to_head') }}</label>
                                <input type="text" class="form-control" id="relation_to_head" name="relation_to_head" value="{{ old('relation_to_head') }}">
                                @error('relation_to_head')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="individual_id_number" class="form-label" data-translate="individual_id_number">{{ __('messages.individual_id_number') }}</label>
                                <input type="number" class="form-control" id="individual_id_number" name="individual_id_number"
                                       maxlength="9" pattern="[0-9]{9}" title="{{ __('messages.must_be_9_digits') }}"
                                       oninput="this.value = this.value.slice(0, 9).replace(/[^0-9]/g, '');">
                                @error('individual_id_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="individual_name" class="form-label" data-translate="individual_name">{{ __('messages.individual_name') }}</label>
                                <input type="text" class="form-control" id="individual_name" name="individual_name" value="{{ old('individual_name') }}">
                                @error('individual_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="birth_date" class="form-label" data-translate="birth_date">{{ __('messages.birth_date') }}</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                                @error('birth_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="displaced_age" class="form-label" data-translate="age">{{ __('messages.age') }}</label>
                                <input type="number" class="form-control" id="displaced_age" name="displaced_age" value="{{ old('displaced_age') }}">
                                @error('displaced_age')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone_number_dis" class="form-label required-field" data-translate="mobile_number_10">{{ __('messages.mobile_number_10') }}</label>
                                <input type="text" class="form-control" id="phone_number_dis" name="phone_number_dis"
                                       maxlength="10" pattern="[0-9]{10}" title="{{ __('messages.must_be_10_digits') }}"
                                       oninput="this.value = this.value.slice(0, 10).replace(/[^0-9]/g, '');"
                                       value="{{ old('phone_number_dis') }}" required>
                                @error('phone_number_dis')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="presence_status" class="form-label" data-translate="presence_status">{{ __('messages.presence_status') }}</label>
                                <select class="form-select" id="presence_status" name="presence_status">
                                    <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                    <option value="present" {{ old('presence_status') == 'present' ? 'selected' : '' }} data-translate="present">{{ __('messages.present') }}</option>
                                    <option value="absent"  {{ old('presence_status') == 'absent'  ? 'selected' : '' }} data-translate="absent">{{ __('messages.absent') }}</option>
                                </select>
                                @error('presence_status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="displaced_from" class="form-label" data-translate="displaced_from">{{ __('messages.displaced_from') }}</label>
                                <input type="text" class="form-control" id="displaced_from" name="displaced_from"
                                       value="{{ old('displaced_from') }}" maxlength="50">
                            </div>
                        </div>

                        <!-- مفقودون -->
                        <div id="missing_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="missing_name" class="form-label" data-translate="missing_name">{{ __('messages.missing_name') }}</label>
                                <input type="text" class="form-control" id="missing_name" name="missing_name"
                                       value="{{ old('missing_name') }}" maxlength="50" required>
                                @error('missing_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date_of_loss" class="form-label" data-translate="date_of_loss">{{ __('messages.date_of_loss') }}</label>
                                <input type="date" class="form-control" id="date_of_loss" name="date_of_loss"
                                       value="{{ old('date_of_loss') }}" required>
                                @error('date_of_loss')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="place_of_loss" class="form-label" data-translate="place_of_loss">{{ __('messages.place_of_loss') }}</label>
                                <input type="text" class="form-control" id="place_of_loss" name="place_of_loss"
                                       value="{{ old('place_of_loss') }}" maxlength="50" required>
                                @error('place_of_loss')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="age" class="form-label" data-translate="age">{{ __('messages.age') }}</label>
                                <input type="number" class="form-control" id="age" name="age" value="{{ old('age') }}" min="0" required>
                                @error('age')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- القطاع الحكومي -->
                <div id="government_div" style="display: none;">
                    <div class="mb-3">
                        <label for="government_subcategory" class="form-label" data-translate="government_subcategory">{{ __('messages.government_subcategory') }}</label>
                        <select class="form-select" id="government_subcategory" name="government_subcategory" onchange="updateGovernmentFields()">
                            <option value="" data-translate="choose_subcategory">{{ __('messages.choose_subcategory') }}</option>
                            <option value="educational" {{ old('government_subcategory') == 'educational' ? 'selected' : '' }} data-translate="educational">{{ __('messages.educational') }}</option>
                            <option value="health"      {{ old('government_subcategory') == 'health'      ? 'selected' : '' }} data-translate="health">{{ __('messages.health') }}</option>
                            <option value="recreational"{{ old('government_subcategory') == 'recreational'? 'selected' : '' }} data-translate="recreational">{{ __('messages.recreational') }}</option>
                            <option value="religious"   {{ old('government_subcategory') == 'religious'   ? 'selected' : '' }} data-translate="religious">{{ __('messages.religious') }}</option>
                            <option value="security"    {{ old('government_subcategory') == 'security'    ? 'selected' : '' }} data-translate="security">{{ __('messages.security') }}</option>
                        </select>
                        @error('government_subcategory')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- التعليمي -->
                    <div id="educational_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="edu_name" class="form-label" data-translate="edu_name">{{ __('messages.edu_name') }}</label>
                            <input type="text" class="form-control" id="edu_name" name="edu_name" value="{{ old('edu_name') }}">
                            @error('edu_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edu_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="edu_governorate" name="edu_governorate" value="{{ old('edu_governorate') }}">
                            @error('edu_governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="damage_status_edu" class="form-label" data-translate="damage_status">{{ __('messages.damage_status') }}</label>
                            <select class="form-select" id="damage_status_edu" name="damage_status_edu">
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                <option value="{{ __('messages.partial_destruction_raw') }}" {{ old('damage_status_edu') == __('messages.partial_destruction_raw') ? 'selected' : '' }} data-translate="partial_destruction">{{ __('messages.partial_destruction') }}</option>
                                <option value="{{ __('messages.total_destruction_raw') }}"   {{ old('damage_status_edu') == __('messages.total_destruction_raw')   ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                            </select>
                            @error('damage_status_edu')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="additional_details" class="form-label" data-translate="additional_details">{{ __('messages.additional_details') }}</label>
                            <textarea class="form-control" id="additional_details" name="additional_details" rows="3">{{ old('additional_details') }}</textarea>
                        </div>
                    </div>

                    <!-- الصحي -->
                    <div id="health_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="health_name" class="form-label" data-translate="health_name">{{ __('messages.health_name') }}</label>
                            <input type="text" class="form-control" id="health_name" name="health_name" value="{{ old('health_name') }}">
                            @error('health_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="health_facility_type" class="form-label" data-translate="health_facility_type">{{ __('messages.health_facility_type') }}</label>
                            <input type="text" class="form-control" id="health_facility_type" name="health_facility_type" value="{{ old('health_facility_type') }}">
                            @error('health_facility_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="health_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="health_governorate" name="health_governorate" value="{{ old('health_governorate') }}">
                            @error('health_governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status_health" class="form-label" data-translate="facility_status">{{ __('messages.facility_status') }}</label>
                            <select class="form-select" id="status_health" name="status_health">
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                <option value="{{ __('messages.partial_damage_raw') }}" {{ old('status_health') == __('messages.partial_damage_raw') ? 'selected' : '' }} data-translate="partial_damage">{{ __('messages.partial_damage') }}</option>
                                <option value="{{ __('messages.total_destruction_raw') }}" {{ old('status_health') == __('messages.total_destruction_raw') ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                                <option value="{{ __('messages.out_of_service_raw') }}"   {{ old('status_health') == __('messages.out_of_service_raw')   ? 'selected' : '' }} data-translate="out_of_service">{{ __('messages.out_of_service') }}</option>
                            </select>
                            @error('status_health')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- الترفيهي -->
                    <div id="recreational_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="rec_name" class="form-label" data-translate="recreational_name">{{ __('messages.recreational_name') }}</label>
                            <input type="text" class="form-control" id="rec_name" name="rec_name" value="{{ old('rec_name') }}" required>
                            @error('rec_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="facility_type" class="form-label" data-translate="facility_type">{{ __('messages.facility_type') }}</label>
                            <input type="text" class="form-control" id="facility_type" name="facility_type" value="{{ old('facility_type') }}" required>
                            @error('facility_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="damage_type" class="form-label" data-translate="damage_type">{{ __('messages.damage_type') }}</label>
                            <select class="form-select" id="damage_type" name="damage_type" required>
                                <option value="" data-translate="choose_damage_type">{{ __('messages.choose_damage_type') }}</option>
                                <option value="{{ __('messages.economic_raw') }}" {{ old('damage_type') == __('messages.economic_raw') ? 'selected' : '' }} data-translate="economic">{{ __('messages.economic') }}</option>
                                <option value="{{ __('messages.social_raw') }}"   {{ old('damage_type') == __('messages.social_raw')   ? 'selected' : '' }} data-translate="social">{{ __('messages.social') }}</option>
                                <option value="{{ __('messages.environmental_raw') }}" {{ old('damage_type') == __('messages.environmental_raw') ? 'selected' : '' }} data-translate="environmental">{{ __('messages.environmental') }}</option>
                                <option value="{{ __('messages.cultural_raw') }}" {{ old('damage_type') == __('messages.cultural_raw') ? 'selected' : '' }} data-translate="cultural">{{ __('messages.cultural') }}</option>
                            </select>
                            @error('damage_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="governorate" name="governorate" value="{{ old('governorate') }}" required>
                            @error('governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="geo_location" class="form-label" data-translate="geo_location">{{ __('messages.geo_location') }}</label>
                            <input type="text" class="form-control" id="geo_location" name="geo_location" value="{{ old('geo_location') }}" required>
                            @error('geo_location')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="description_entertainment" class="form-label" data-translate="description_optional">{{ __('messages.description_optional') }}</label>
                            <textarea class="form-control" id="description_entertainment" name="description_entertainment">{{ old('description_entertainment') }}</textarea>
                            @error('description_entertainment')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status_entertainment" class="form-label" data-translate="damage_status">{{ __('messages.damage_status') }}</label>
                            <select class="form-select" id="status_entertainment" name="status_entertainment" required>
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                <option value="{{ __('messages.total_damage_raw') }}"   {{ old('status_entertainment') == __('messages.total_damage_raw')   ? 'selected' : '' }} data-translate="total_damage">{{ __('messages.total_damage') }}</option>
                                <option value="{{ __('messages.severe_partial_damage_raw') }}" {{ old('status_entertainment') == __('messages.severe_partial_damage_raw') ? 'selected' : '' }} data-translate="severe_partial_damage">{{ __('messages.severe_partial_damage') }}</option>
                            </select>
                            @error('status_entertainment')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- الديني -->
                    <div id="religious_div" style="display: none;">
                        <div class="mb-3">
                            <label for="religious_subcategory" class="form-label" data-translate="religious_subcategory">{{ __('messages.religious_subcategory') }}</label>
                            <select class="form-select" id="religious_subcategory" name="religious_subcategory" onchange="updateReligiousFields()">
                                <option value="" data-translate="choose_subcategory">{{ __('messages.choose_subcategory') }}</option>
                                <option value="mosque"   {{ old('religious_subcategory') == 'mosque'   ? 'selected' : '' }} data-translate="mosque">{{ __('messages.mosque') }}</option>
                                <option value="church"   {{ old('religious_subcategory') == 'church'   ? 'selected' : '' }} data-translate="church">{{ __('messages.church') }}</option>
                                <option value="cemetery" {{ old('religious_subcategory') == 'cemetery' ? 'selected' : '' }} data-translate="cemetery">{{ __('messages.cemetery') }}</option>
                            </select>
                            @error('religious_subcategory')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- المسجد -->
                        <div id="mosque_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="mosque_name" class="form-label" data-translate="mosque_name">{{ __('messages.mosque_name') }}</label>
                                <input type="text" class="form-control" id="mosque_name" name="mosque_name" value="{{ old('mosque_name') }}" required>
                                @error('mosque_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                                <input type="text" class="form-control" id="mosque_governorate" name="mosque_governorate" value="{{ old('mosque_governorate') }}" required>
                                @error('mosque_governorate')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_address" class="form-label" data-translate="address">{{ __('messages.address') }}</label>
                                <input type="text" class="form-control" id="mosque_address" name="mosque_address" value="{{ old('mosque_address') }}" required>
                                @error('mosque_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_status" class="form-label" data-translate="mosque_status">{{ __('messages.mosque_status') }}</label>
                                <select class="form-select" id="mosque_status" name="mosque_status" required>
                                    <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                    <option value="{{ __('messages.total_destruction_raw') }}"   {{ old('mosque_status') == __('messages.total_destruction_raw')   ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                                    <option value="{{ __('messages.partial_destruction_raw') }}" {{ old('mosque_status') == __('messages.partial_destruction_raw') ? 'selected' : '' }} data-translate="partial_destruction">{{ __('messages.partial_destruction') }}</option>
                                </select>
                                @error('mosque_status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_area" class="form-label" data-translate="area_sqm">{{ __('messages.area_sqm') }}</label>
                                <input type="number" step="0.01" class="form-control" id="mosque_area" name="mosque_area" value="{{ old('mosque_area') }}">
                                @error('mosque_area')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_floors" class="form-label" data-translate="floors_count">{{ __('messages.floors_count') }}</label>
                                <input type="text" class="form-control" id="mosque_floors" name="mosque_floors" value="{{ old('mosque_floors') }}">
                                @error('mosque_floors')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mosque_cost" class="form-label" data-translate="estimated_cost_million">{{ __('messages.estimated_cost_million') }}</label>
                                <input type="number" step="0.01" class="form-control" id="mosque_cost" name="mosque_cost" value="{{ old('mosque_cost') }}">
                                @error('mosque_cost')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الكنيسة -->
                        <div id="church_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="church_name" class="form-label" data-translate="church_name">{{ __('messages.church_name') }}</label>
                                <input type="text" class="form-control" id="church_name" name="church_name" value="{{ old('church_name') }}" required placeholder="{{ __('messages.enter_church_name') }}">
                                @error('church_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="church_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                                <input type="text" class="form-control" id="church_governorate" name="church_governorate" value="{{ old('church_governorate') }}" required placeholder="{{ __('messages.enter_governorate') }}">
                                @error('church_governorate')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="church_address" class="form-label" data-translate="address">{{ __('messages.address') }}</label>
                                <input type="text" class="form-control" id="church_address" name="church_address" value="{{ old('church_address') }}" required placeholder="{{ __('messages.enter_detailed_address') }}">
                                @error('church_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="church_status" class="form-label" data-translate="church_status">{{ __('messages.church_status') }}</label>
                                <select class="form-select" id="church_status" name="church_status" required>
                                    <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                    <option value="{{ __('messages.total_destruction_raw') }}"   {{ old('church_status') == __('messages.total_destruction_raw')   ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                                    <option value="{{ __('messages.partial_destruction_raw') }}" {{ old('church_status') == __('messages.partial_destruction_raw') ? 'selected' : '' }} data-translate="partial_destruction">{{ __('messages.partial_destruction') }}</option>
                                </select>
                                @error('church_status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="description_ch" class="form-label" data-translate="description">{{ __('messages.description') }}</label>
                                <textarea class="form-control" id="description_ch" name="description_ch" rows="4" placeholder="{{ __('messages.enter_description') }}">{{ old('description_ch') }}</textarea>
                                @error('description_ch')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="church_notes" class="form-label" data-translate="notes">{{ __('messages.notes') }}</label>
                                <textarea class="form-control" id="church_notes" name="church_notes" rows="4" placeholder="{{ __('messages.enter_notes') }}">{{ old('church_notes') }}</textarea>
                                @error('church_notes')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- المقبرة -->
                        <div id="cemetery_div" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="cemetery_name" class="form-label" data-translate="cemetery_name">{{ __('messages.cemetery_name') }}</label>
                                <input type="text" class="form-control" id="cemetery_name" name="cemetery_name" value="{{ old('cemetery_name') }}" required placeholder="{{ __('messages.enter_cemetery_name') }}">
                                @error('cemetery_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cemetery_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                                <input type="text" class="form-control" id="cemetery_governorate" name="cemetery_governorate" value="{{ old('cemetery_governorate') }}" required placeholder="{{ __('messages.enter_governorate') }}">
                                @error('cemetery_governorate')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cemetery_location_details" class="form-label" data-translate="location_details">{{ __('messages.location_details') }}</label>
                                <textarea class="form-control" id="cemetery_location_details" name="cemetery_location_details" rows="4" placeholder="{{ __('messages.enter_location_details') }}">{{ old('cemetery_location_details') }}</textarea>
                                @error('cemetery_location_details')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cemetery_damage_status" class="form-label" data-translate="damage_status_optional">{{ __('messages.damage_status_optional') }}</label>
                                <select class="form-select" id="cemetery_damage_status" name="cemetery_damage_status">
                                    <option value="" data-translate="choose_status_optional">{{ __('messages.choose_status_optional') }}</option>
                                    <option value="{{ __('messages.total_destruction_raw') }}" {{ old('cemetery_damage_status') == __('messages.total_destruction_raw') ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                                    <option value="{{ __('messages.partial_damage_raw') }}"    {{ old('cemetery_damage_status') == __('messages.partial_damage_raw')    ? 'selected' : '' }} data-translate="partial_damage">{{ __('messages.partial_damage') }}</option>
                                </select>
                                @error('cemetery_damage_status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- الأمني -->
                    <div id="security_div" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="Facilities_name" class="form-label" data-translate="facility_name">{{ __('messages.facility_name') }}</label>
                            <input type="text" class="form-control" id="Facilities_name" name="Facilities_name" value="{{ old('Facilities_name') }}">
                            @error('Facilities_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="security_governorate" class="form-label" data-translate="governorate">{{ __('messages.governorate') }}</label>
                            <input type="text" class="form-control" id="security_governorate" name="security_governorate" value="{{ old('security_governorate') }}">
                            @error('security_governorate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="type_Facilities" class="form-label" data-translate="facility_type">{{ __('messages.facility_type') }}</label>
                            <select class="form-select" id="type_Facilities" name="type_Facilities">
                                <option value="" data-translate="choose_type">{{ __('messages.choose_type') }}</option>
                                <option value="{{ __('messages.municipality_raw') }}" {{ old('type_Facilities') == __('messages.municipality_raw') ? 'selected' : '' }} data-translate="municipality">{{ __('messages.municipality') }}</option>
                                <option value="{{ __('messages.police_station_raw') }}" {{ old('type_Facilities') == __('messages.police_station_raw') ? 'selected' : '' }} data-translate="police_station">{{ __('messages.police_station') }}</option>
                            </select>
                            @error('type_Facilities')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="damage_status" class="form-label" data-translate="damage_status">{{ __('messages.damage_status') }}</label>
                            <select class="form-select" id="damage_status" name="damage_status">
                                <option value="" data-translate="choose_status">{{ __('messages.choose_status') }}</option>
                                <option value="{{ __('messages.partial_damage_alt_raw') }}" {{ old('damage_status') == __('messages.partial_damage_alt_raw') ? 'selected' : '' }} data-translate="partial_damage_alt">{{ __('messages.partial_damage_alt') }}</option>
                                <option value="{{ __('messages.heavily_damaged_raw') }}" {{ old('damage_status') == __('messages.heavily_damaged_raw') ? 'selected' : '' }} data-translate="heavily_damaged">{{ __('messages.heavily_damaged') }}</option>
                                <option value="{{ __('messages.total_destruction_raw') }}" {{ old('damage_status') == __('messages.total_destruction_raw') ? 'selected' : '' }} data-translate="total_destruction">{{ __('messages.total_destruction') }}</option>
                            </select>
                            @error('damage_status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ملاحظات إضافية وصور -->
                <div class="mb-3">
                    <label for="description_r" class="form-label" data-translate="additional_notes">{{ __('messages.additional_notes') }}</label>
                    <textarea class="form-control" id="description_r" name="description_r" rows="3" >{{ old('description_r') }}</textarea>
                    @error('description_r')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- تأكيد المعلومات -->
                <div class="mb-3">
                    <label for="confirmation" class="form-label required-field" data-translate="confirmation">{{ __('messages.confirmation') }}</label>
                    <input type="checkbox" class="form-check-input" id="confirmation" name="confirmation" required>
                    <label class="form-check-label" for="confirmation" data-translate="confirm_truth">{{ __('messages.confirm_truth') }}</label>
                    @error('confirmation')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg" data-translate="submit_report">{{ __('messages.submit_report') }}</button>
                </div>
            </div>
        </form>
    </div>
@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    'use strict';

    // ===== i18n helper: يسحب نصوص الرسائل من عناصر مخفية بالصفحة =====
    // مثال: <span id="i18n-success" data-i18n="تم الإرسال بنجاح"></span>
    function t(id, fallback='') {
        const el = document.getElementById(id);
        return el ? (el.dataset.i18n || el.textContent || fallback) : fallback;
    }

    // ===== CSRF & Ajax headers (Laravel سيعتبر الطلب AJAX ويرجع JSON 422) =====
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || document.querySelector('input[name=_token]')?.value || '';
    const ajaxHeaders = {
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
    };

    // ====== Utilities: required attrs ======
    function addRequiredAttributes(names) {
        names.forEach(name => {
            const field = document.getElementsByName(name)[0];
            if (field && !field.hasAttribute('required')) field.setAttribute('required','required');
        });
    }
    function removeRequiredAttributes() {
        document.querySelectorAll('input, select, textarea').forEach(field => {
            if (field.hasAttribute('required') && !field.closest('.always-required')) {
                field.removeAttribute('required');
            }
        });
    }

    // ====== Show/Hide helpers ======
    function show(el){ if (el) el.style.display='block'; }
    function hide(el){ if (el) el.style.display='none'; }

    // ====== Sections togglers (نفس منطقك لكن مع تحققات وجود) ======
    function updateSubcategories() {
        const category = document.getElementById('category_id')?.value;
        const ids = ['private_div','government_div','humanitarian_div','residential_div','industrial_div',
                     'educational_div','health_div','recreational_div','religious_div','security_div',
                     'martyrs_div','displaced_div','missing_div'];
        ids.forEach(id => hide(document.getElementById(id)));
        removeRequiredAttributes();

        addRequiredAttributes(['full_name','id_number','phone_number','address','category_id','confirmation']);

        if (!category) return initializeUserDropdown();

        if (category == '1') { // خاص
            show(document.getElementById('private_div'));
            addRequiredAttributes(['private_subcategory']);
            updatePrivateFields();
        } else if (category == '2') { // حكومي
            show(document.getElementById('government_div'));
            addRequiredAttributes(['government_subcategory']);
            updateGovernmentFields();
        }
        initializeUserDropdown();
    }

    function updatePrivateFields() {
        const sub = document.getElementById('private_subcategory')?.value;
        const residential = document.getElementById('residential_div');
        const industrial  = document.getElementById('industrial_div');
        const human       = document.getElementById('humanitarian_div');
        const martyrs     = document.getElementById('martyrs_div');
        const displaced   = document.getElementById('displaced_div');
        const missing     = document.getElementById('missing_div');

        [residential, industrial, human, martyrs, displaced, missing].forEach(hide);
        removeRequiredAttributes();

        if (sub === 'residential') {
            show(residential);
            addRequiredAttributes(['person_name','ID_number','phone_number_res','residential_governorate','damage_status_hou']);
        } else if (sub === 'industrial') {
            show(industrial);
            addRequiredAttributes(['industrial_name','industrial_sector','industrial_governorate','type_of_damage']);
        } else if (sub === 'humanitarian') {
            show(human);
            addRequiredAttributes(['humanitarian_subcategory']);
            updateHumanitarianFields();
        }
        initializeUserDropdown();
    }

    function updateHumanitarianFields() {
        const sub = document.getElementById('humanitarian_subcategory')?.value;
        const martyrs   = document.getElementById('martyrs_div');
        const displaced = document.getElementById('displaced_div');
        const missing   = document.getElementById('missing_div');

        [martyrs, displaced, missing].forEach(hide);
        removeRequiredAttributes();

        if (sub === 'martyrs') {
            show(martyrs);
            addRequiredAttributes(['martyr_id_number','martyr_name','martyr_birth_date','martyr_gender']);
        } else if (sub === 'displaced') {
            show(displaced);
            addRequiredAttributes([
                'head_id_number','head_name','relation_to_head','individual_id_number','individual_name',
                'birth_date','displaced_age','phone_number_dis','gender','presence_status'
            ]);
        } else if (sub === 'missing') {
            show(missing);
            addRequiredAttributes(['missing_name','date_of_loss','place_of_loss','age']);
        }
        initializeUserDropdown();
    }

    function updateGovernmentFields() {
        const sub = document.getElementById('government_subcategory')?.value;
        const edu = document.getElementById('educational_div');
        const health = document.getElementById('health_div');
        const rec = document.getElementById('recreational_div');
        const rel = document.getElementById('religious_div');
        const sec = document.getElementById('security_div');

        [edu, health, rec, rel, sec].forEach(hide);
        removeRequiredAttributes();

        if (sub === 'educational') {
            show(edu);
            addRequiredAttributes(['edu_name','edu_governorate','damage_status_edu']);
        } else if (sub === 'health') {
            show(health);
            addRequiredAttributes(['health_name','health_facility_type','health_governorate','status_health']);
        } else if (sub === 'recreational') {
            show(rec);
            addRequiredAttributes(['rec_name','facility_type','damage_type','governorate','geo_location','status_entertainment']);
        } else if (sub === 'religious') {
            show(rel);
            addRequiredAttributes(['religious_subcategory']);
            updateReligiousFields();
        } else if (sub === 'security') {
            show(sec);
            addRequiredAttributes(['Facilities_name','security_governorate','type_Facilities','damage_status']);
        }
        initializeUserDropdown();
    }

    function updateReligiousFields() {
        const sub = document.getElementById('religious_subcategory')?.value;
        const mosque = document.getElementById('mosque_div');
        const church = document.getElementById('church_div');
        const cemetery = document.getElementById('cemetery_div');

        [mosque, church, cemetery].forEach(hide);
        removeRequiredAttributes();

        if (sub === 'mosque') {
            show(mosque);
            addRequiredAttributes(['mosque_name','mosque_governorate','mosque_address','mosque_status']);
        } else if (sub === 'church') {
            show(church);
            addRequiredAttributes(['church_name','church_governorate','church_address','church_status','description_ch']);
        } else if (sub === 'cemetery') {
            show(cemetery);
            addRequiredAttributes(['cemetery_name','cemetery_governorate','cemetery_location_details']);
        }
        initializeUserDropdown();
    }

    // ====== Numbers normalization ======
    function bindNumberSanitizers() {
        const ids = ['id_number','phone_number','ID_number','martyr_id_number','head_id_number','individual_id_number','phone_number_res','phone_number_dis'];
        ids.map(id => document.getElementById(id)).forEach(input => {
            if (!input) return;
            input.addEventListener('input', function() {
                // أرقام فقط
                this.value = this.value.replace(/[^0-9]/g, '');
                // حدود الطول
                if (this.id !== 'phone_number_dis' && this.value.length > 9) this.value = this.value.slice(0,9);
                if (this.id === 'phone_number_dis' && this.value.length > 10) this.value = this.value.slice(0,10);
            });
            input.addEventListener('wheel', e => e.preventDefault(), { passive: false });
        });
    }

    // ====== Bootstrap dropdown (الطريقة الرسمية) ======
    function initializeUserDropdown() {
        const trigger = document.querySelector('.user-dropdown #userDropdown');
        if (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                const dd = bootstrap.Dropdown.getOrCreateInstance(trigger);
                dd.toggle();
            });
        }
    }

    // ====== Alerts helper ======
    function flash(kind, html) {
        const box = document.getElementById('alertContainer');
        if (!box) return;
        box.innerHTML = `
            <div class="alert alert-${kind} alert-dismissible fade show" role="alert">
                ${html}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
        box.style.display = 'block';
    }

    // ====== Submit (AJAX) ======
    document.addEventListener('DOMContentLoaded', function () {
        // تجهيز الأزرار والحقول
        updateSubcategories();
        addRequiredAttributes(['full_name','id_number','phone_number','address','category_id','confirmation']);
        bindNumberSanitizers();
        initializeUserDropdown();

        const form = document.getElementById('reportForm');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            // لو الاستضافة ما بترجع JSON من Route، تأكد من Middleware/Controller
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: ajaxHeaders,
            })
            .then(async (res) => {
                // Laravel يرجع 422 مع JSON لو فيه أخطاء تحقق عند Ajax. :contentReference[oaicite:3]{index=3}
                const isJson = (res.headers.get('content-type') || '').includes('application/json');
                const data = isJson ? await res.json() : {};
                if (!res.ok) {
                    if (res.status === 422 && data?.errors) {
                        const items = Object.values(data.errors).flat().map(msg => `<li>${msg}</li>`).join('');
                        flash('danger', `<strong>${t('i18n-form-invalid', 'هناك أخطاء بالمدخلات')}:</strong><ul class="mb-0">${items}</ul>`);
                    } else {
                        flash('danger', t('i18n-network-error', 'حدث خطأ أثناء الإرسال. حاول مرة أخرى.'));
                    }
                    throw new Error(`HTTP ${res.status}`);
                }
                    // نجاح
                const message = data?.message || translations['i18n-success'] || 'تم الإرسال بنجاح';
    flash('success', message);
    form.reset();
    updateSubcategories();
    setTimeout(() => window.location.reload(), 2000);
    })
    .catch(err => {
        console.error('Fetch Error:', err);
        const errorMsg = translations['i18n-finsh'] || ',تم انتهاء عدد الطلبات الخاصة بك 10 طلبات مسجلة.';
        flash('danger', errorMsg);
    });
        });

        // مستمعات التغيير—نتأكد من وجود العناصر
        const safeOn = (id, evt, fn) => { const el = document.getElementById(id); if (el) el.addEventListener(evt, fn); };
        safeOn('category_id', 'change', updateSubcategories);
        safeOn('private_subcategory', 'change', updatePrivateFields);
        safeOn('humanitarian_subcategory', 'change', updateHumanitarianFields);
        safeOn('government_subcategory', 'change', updateGovernmentFields);
        safeOn('religious_subcategory', 'change', updateReligiousFields);
    });
})();
</script>
@endpush
