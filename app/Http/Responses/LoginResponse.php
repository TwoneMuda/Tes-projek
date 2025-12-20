<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();
        $role = $user ? strtolower(trim($user->role)) : '';

        // 1. Jika READER -> Ke Home
        if ($role === 'reader') {
            return redirect()->to('/');
        }

        return redirect()->to(filament()->getUrl()); 
    }
}