<?php

namespace App\Filament\Widgets;

use App\Models\News;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    // Atur refresh otomatis (opsional, misal tiap 15 detik)
    // protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $user = auth()->user();

        // ==========================================
        // 1. STATISTIK UNTUK ADMIN
        // ==========================================
        if ($user->isAdmin()) {
            return [
                Stat::make('Total User', User::count())
                    ->description('Semua pengguna terdaftar')
                    ->descriptionIcon('heroicon-m-users')
                    ->color('primary'),

                Stat::make('Total Berita', News::count())
                    ->description('Semua berita di database')
                    ->descriptionIcon('heroicon-m-newspaper')
                    ->chart([7, 2, 10, 3, 15, 4, 17]) // Grafik dummy hiasan
                    ->color('success'),

                Stat::make('Butuh Review', News::where('status', 'review')->count())
                    ->description('Berita menunggu persetujuan')
                    ->descriptionIcon('heroicon-m-bell-alert')
                    ->color('danger'), // Merah biar eye-catching
                Stat::make('Berita Tayang', News::where('status', 'published')->count())
                    ->description('Berita yang sudah dipublikasikan')
                    ->descriptionIcon('heroicon-m-bell-alert')
                    ->color('grey'),
            ];
        }

        // ==========================================
        // 2. STATISTIK UNTUK REDAKTUR
        // ==========================================
        if ($user->role === 'redaktur') { // Sesuaikan jika pakai method isRedaktur()
            return [
                Stat::make('Menunggu Review', News::where('status', 'review')->count())
                    ->description('Tugas Anda saat ini')
                    ->descriptionIcon('heroicon-m-pencil-square')
                    ->color('warning'),

                Stat::make('Sudah Tayang', News::where('status', 'published')->count())
                    ->description('Total berita published')
                    ->color('success'),
            ];
        }

        // ==========================================
        // 3. STATISTIK UNTUK AUTHOR
        // ==========================================
        if ($user->role === 'author') {
            $myAuthorId = $user->id;

            return [
                Stat::make('Berita Saya', News::where('author_id', $myAuthorId)->count())
                    ->description('Total tulisan Anda')
                    ->color('primary'),

                Stat::make('Tayang', News::where('author_id', $myAuthorId)->where('status', 'published')->count())
                    ->description('Berita yang sudah publik')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->color('success'),

                Stat::make('Ditolak', News::where('author_id', $myAuthorId)->where('status', 'rejected')->count())
                    ->description('Perlu revisi segera')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('danger'),
            ];
        }

        // Jika Reader (Biasanya kosong atau dialihkan)
        return [];
    }
}   