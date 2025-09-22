@extends('layouts.app')

@section('title', __('messages.edit_user'))

@section('content')
<div class="container py-4">
    <h2 class="mb-4" data-translate="edit_user">{{ __('messages.edit_user') }}</h2>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('users.update', $user->user_id) }}" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="full_name" class="form-label" data-translate="full_name">
                            {{ __('messages.full_name') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                               id="full_name" name="full_name"
                               value="{{ old('full_name', $user->full_name) }}" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="id_number" class="form-label" data-translate="id_number">
                            {{ __('messages.id_number') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('id_number') is-invalid @enderror"
                               id="id_number" name="id_number"
                               value="{{ old('id_number', $user->id_number) }}" required>
                        @error('id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="phone_number" class="form-label" data-translate="phone_number">
                            {{ __('messages.phone_number') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                               id="phone_number" name="phone_number"
                               value="{{ old('phone_number', $user->phone_number) }}" required>
                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" data-translate="save_changes">
                        {{ __('messages.save_changes') }}
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2" data-translate="cancel">
                        {{ __('messages.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

    </script>
@endsection
