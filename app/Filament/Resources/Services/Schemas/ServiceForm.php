<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Service Information')
                    ->schema([
                        Select::make('service_category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, callable $set) => 
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),
                        
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        
                        Textarea::make('short_description')
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Brief description for service cards'),
                        
                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'bulletList',
                                'italic',
                                'orderedList',
                                'redo',
                                'undo',
                            ]),
                        
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('AED')
                            ->minValue(0)
                            ->step(0.01),
                        
                        TextInput::make('duration')
                            ->required()
                            ->numeric()
                            ->suffix('minutes')
                            ->minValue(5)
                            ->step(5)
                            ->helperText('Service duration in minutes'),
                        
                        TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Display order'),
                        
                        Toggle::make('is_featured')
                            ->label('Featured Service')
                            ->helperText('Show on homepage'),
                        
                        Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Service Images')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('service_images')
                            ->collection('service_images')
                            ->multiple()
                            ->image()
                            ->imageEditor()
                            ->reorderable()
                            ->maxFiles(5)
                            ->maxSize(5120)
                            ->helperText('Upload up to 5 images. First image will be the main image.'),
                    ]),
            ]);
    }
}