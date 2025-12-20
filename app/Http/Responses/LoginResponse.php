<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // 1. Ambil User
        $user = Auth::user();

        // 2. Cek apakah user adalah READER
        // (Gunakan strtolower & trim untuk memastikan tidak ada kesalahan huruf/spasi)
        if ($user && strtolower(trim($user->role)) === 'reader') {
            
            // JIKA READER -> LEMPAR KE HALAMAN UTAMA
            return redirect()->to('/');
        }

        // 3. JIKA BUKAN READER (Admin/Author) -> LEMPAR KE DASHBOARD
        // Filament secara otomatis tahu dashboard mana yang harus dituju
        return redirect()->intended(filament()->getUrl());
    }
}