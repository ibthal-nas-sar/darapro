@extends('layouts.app')
@section('title', __('messages.edit_request_status'))

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0" data-translate="edit_request_status_number">
                {{ __('messages.edit_request_status') }} #{{ $request->request_id }}
            </h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('requests.update', $request->request_id) }}" method="POST" id="update-form">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" data-translate="status">{{ __('messages.status') }}</label>
                    <select name="status_id" id="status_id" class="form-select @error('status_id') is-invalid @enderror" required>
                        <option value="1" {{ old('status_id', $request->status_id) == 1 ? 'selected' : '' }} data-translate="pending">{{ __('messages.pending') }}</option>
                        <option value="2" {{ old('status_id', $request->status_id) == 2 ? 'selected' : '' }} data-translate="approved">{{ __('messages.approved') }}</option>
                        <option value="3" {{ old('status_id', $request->status_id) == 3 ? 'selected' : '' }} data-translate="rejected">{{ __('messages.rejected') }}</option>
                    </select>
                    @error('status_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="rejection_reason_field" style="display: {{ old('status_id', $request->status_id) == 3 ? 'block' : 'none' }};">
                    <label for="rejection_reason" class="form-label" data-translate="rejection_reason">{{ __('messages.rejection_reason') }}</label>
                    <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="3">{{ old('rejection_reason', $request->rejection_reason ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="comments" class="form-label" data-translate="comments_optional">{{ __('messages.comments_optional') }}</label>
                    <textarea name="comments" id="comments" class="form-control" rows="3">{{ old('comments', $request->comments ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" data-translate="save_changes">
                    {{ __('messages.save_change') }}
                </button>
                <a href="{{ route('requests.index') }}" class="btn btn-outline-secondary ms-2" data-translate="cancel">
                    {{ __('messages.cancel') }}
                </a>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('status_id').addEventListener('change', function() {
        const rejectionField = document.getElementById('rejection_reason_field');
        if (this.value == 3) {
            rejectionField.style.display = 'block';
        } else {
            rejectionField.style.display = 'none';
        }
    });
</script>
@endsection
