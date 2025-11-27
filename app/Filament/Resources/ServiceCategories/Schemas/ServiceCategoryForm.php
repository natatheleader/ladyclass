<?php

namespace App\Filament\Resources\ServiceCategoryResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Illuminate\Support\Str;

class ServiceCategoryForm
{
    public static function schema(): array
    {
        return [
            Section::make('Category Information')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                    TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Textarea::make('description')
                        ->rows(3)
                        ->columnSpanFull(),

                    TextInput::make('icon')
                        ->maxLength(255)
                        ->helperText('Icon name or class'),
                ])
                ->columns(2),

            Section::make('Category Image')
                ->schema([
                    SpatieMediaLibraryFileUpload::make('category_image')
                        ->label('Category Image')
                        ->collection('category_image')
                        ->image()
                        ->imageEditor()
                        ->maxSize(2048)
                        ->helperText('Upload a representative image for this category')
                        ->columnSpanFull(),
                ]),

            Section::make('Settings')
                ->schema([
                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),

                    TextInput::make('order')
                        ->numeric()
                        ->default(0)
                        ->helperText('Lower numbers appear first'),
                ])
                ->columns(2),
        ];
    }
}