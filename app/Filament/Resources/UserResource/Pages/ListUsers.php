<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function mount(): void
    {
        $user = auth()->user();

        // Jika BUKAN Admin, langsung paksa pindah ke halaman Edit miliknya sendiri
        if (! $user->isAdmin()) {
            // Arahkan ke rute edit dengan ID user yang sedang login
            redirect(UserResource::getUrl('edit', ['record' => $user->id]));
            return; // Stop proses loading tabel
        }

        parent::mount(); // Jika Admin, lanjut buka tabel biasa
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}