<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Http\RedirectResponse;

class CustomLogin extends Login
{
    protected function getLoginResponse(): LoginResponse
    {
        // 🔍 DEBUGGING START
        // Hapus kode ini nanti jika sudah berhasil
        // dd('Role Saya Adalah: ' . auth()->user()->role);
        // 🔍 DEBUGGING END

        // Cek apakah role adalah 'reader' (pastikan huruf kecil/besar sesuai database)
        if (strtolower(auth()->user()->role) === 'reader') {
            
            return new class implements LoginResponse {
                public function toResponse($request): RedirectResponse {
                    // Kita arahkan ke route 'landing' yang sudah Anda buat di web.php
                    return redirect()->route('landing');
                }
            };
        }

        // Jika bukan reader (Admin/Author), biarkan masuk dashboard
        return parent::getLoginResponse();
    }
}