@extends('layouts.app')
@section('title', __('messages.user_details'))

@section('content')
<div class="container-fluid py-5">
    <h2 data-translate="user_details">{{ __('messages.user_details') }}</h2>

    <div class="card">
        <div class="card-body">
            <p>
                <strong data-translate="full_name">{{ __('messages.full_name') }}:</strong>
                {{ $user->full_name }}
            </p>
            <p>
                <strong data-translate="id_number">{{ __('messages.id_number') }}:</strong>
                {{ $user->id_number }}
            </p>
            <p>
                <strong data-translate="phone_number">{{ __('messages.phone_number') }}:</strong>
                {{ $user->phone_number }}
            </p>
            <p>
                <strong data-translate="role">{{ __('messages.role') }}:</strong>
                {{ $user->role->role_name ?? __('messages.not_specified') }}
            </p>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <div>
                <a href="{{ route('users.edit', $user->user_id) }}" class="btn btn-warning btn-sm" data-translate="edit">
                    {{ __('messages.edit') }}
                </a>

                <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('{{ __('messages.confirm_delete_user') }}')"
                        data-translate="delete">
                        {{ __('messages.delete') }}
                    </button>
                </form>
            </div>

            <a href="{{ route('dashboard.admin') }}" class="btn btn-secondary btn-sm" data-translate="back_to_users">
                {{ __('messages.back_to_users') }}
            </a>
        </div>
    </div>
</div>
@endsection
