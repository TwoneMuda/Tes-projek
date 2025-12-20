<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\News;
use App\Models\Author;
use Filament\Tables;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use form\Components\select;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use function Laravel\Prompts\form;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\NewsResource\Pages;


use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\NewsResource\RelationManagers;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function canViewAny(): bool
    {
        return auth()->user()->role !== 'reader';
    }    
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();

        // Jika bukan admin, batasi hanya berita milik author terkait
        if (auth()->user()->isAdmin()) {
            return $query;
        }

        if (auth()->user()->isRedaktur()) {
        return $query->where('status', 'review');
        }


        return $query->where('user_id', $user->id);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                Forms\Components\Placeholder::make('rejection_alert')
                    ->label('⚠️ Status: Ditolak')
                    ->content(fn ($record) => $record->rejection_note)
                    ->extraAttributes(['class' => 'text-danger-600 font-bold']),
                ])
                    // Hanya muncul jika record ada (mode edit) DAN statusnya 'rejected'
                    ->visible(fn ($record) => $record?->status === 'rejected' && $record?->rejection_note)
                    ->columnSpanFull(),
                Forms\Components\Select::make('user_id')
                    ->label('Author')
                    ->relationship('user', 'name', function ($query) {
                        return $query->whereIn('role', ['admin', 'author', 'redaktur']);
                    })
                    ->default(fn () => auth()->id()) 
                    ->disabled(fn () => !auth()->user()->isAdmin()) 
                    ->dehydrated() 
                    ->required(),
                    
                Forms\Components\Select::make('category_id')
                    ->relationship('newsCategory', 'title')
                    ->required(),
                Forms\Components\TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->unique(ignoreRecord: true)
                    ->readOnly(),
                Forms\Components\FileUpload::make('thumbnail')
                    ->image()
                    ->directory('news-thumbnails')
                    ->columnSpanFull()
                    ->required(),
                Forms\Components\RichEditor::make('content')
                    ->columnSpanFull()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('Author')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('newsCategory.title')->label('Category')->sortable()->searchable(),
                Tables\columns\TextColumn::make('status')
                ->sortable()->badge()
                ->color(fn (string $state): string => match ($state) {
                    'draft' => 'gray',
                    'review' => 'warning',
                    'published' => 'success',
                    'rejected' => 'danger',
                    default => 'gray',
                }),
                
                tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->relationship('newsCategory', 'title'),
                Tables\Filters\SelectFilter::make('user_id')
                ->label('Author')
                ->relationship('user', 'name', fn(Builder $query) => $query->whereIn('role', ['admin', 'author', 'redaktur'])),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'review' => 'Review',
                        'published' => 'Published',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => auth()->user()->isAdmin() || (auth()->user()->isAuthor() && $record->user_id === auth()->id())),
                // Tombol Approve
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (News $record) => auth()->user()->isRedaktur())
                    ->requiresConfirmation()
                    ->action(fn (News $record) => $record->update(['status' => 'published'])),

                // Tombol Reject
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn () => auth()->user()->isRedaktur())
                    ->requiresConfirmation()
                    ->form([
                Forms\Components\Textarea::make('rejection_note')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->action(function (News $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_note' => $data['rejection_note'],
                        ]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(fn () => auth()->user()->isAdmin() || auth()->user()->isAuthor()),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
