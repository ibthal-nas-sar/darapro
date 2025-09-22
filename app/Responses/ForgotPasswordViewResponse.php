<?php

namespace App\Responses;

use Laravel\Fortify\Contracts\RequestPasswordResetLinkViewResponse;

class ForgotPasswordViewResponse implements RequestPasswordResetLinkViewResponse
{
    public function toResponse($request)
    {
        return view('auth.forgot-password');
    }
}