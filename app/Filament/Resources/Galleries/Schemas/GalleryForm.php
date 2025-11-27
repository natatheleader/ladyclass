<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gallery Information')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        
                        Select::make('category')
                            ->options([
                                'Before/After' => 'Before/After',
                                'Hair' => 'Hair',
                                'Nails' => 'Nails',
                                'Facial' => 'Facial',
                                'Massage' => 'Massage',
                                'Workspace' => 'Workspace',
                                'Team' => 'Team',
                            ])
                            ->searchable()
                            ->helperText('Category for organizing gallery images'),
                        
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Display order'),
                        
                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->helperText('Show on homepage'),
                    ])
                    ->columns(2),

                Section::make('Gallery Images')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('gallery_images')
                            ->collection('gallery_images')
                            ->multiple()
                            ->image()
                            ->imageEditor()
                            ->reorderable()
                            ->maxFiles(10)
                            ->maxSize(5120)
                            ->helperText('Upload up to 10 images'),
                    ]),
            ]);
    }
}