<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Staff Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('position')
                            ->required()
                            ->maxLength(255)
                            ->helperText('e.g., Senior Hair Stylist, Nail Technician'),
                        
                        TextInput::make('specialty')
                            ->maxLength(255)
                            ->helperText('e.g., Balayage Expert, Acrylic Nails Specialist'),
                        
                        Textarea::make('bio')
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText('Brief professional bio'),
                        
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        
                        TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Display order'),
                        
                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Show on website and available for bookings'),
                    ])
                    ->columns(2),

                Section::make('Staff Photo')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('staff_photo')
                            ->collection('staff_photo')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->maxSize(5120)
                            ->helperText('Recommended: Square photo (500x500px)'),
                    ]),
            ]);
    }
}