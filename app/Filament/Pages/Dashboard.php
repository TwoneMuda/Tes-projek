<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\DashboardStats; // Jangan lupa import widget statistik tadi

class Dashboard extends BaseDashboard
{

    // 1. Logika: Sembunyikan menu Dashboard jika Reader
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role !== 'reader';
    }

    public function mount()
    {
        $user = auth()->user();
        if ($user->role === 'reader') {
            return redirect()->to('/dashboard/users/' . $user->id . '/edit');
        }
    }


    // 2. Logika: Tampilkan Widget Statistik
    public function getWidgets(): array
    {
        return [
            DashboardStats::class,
        ];
    }
}