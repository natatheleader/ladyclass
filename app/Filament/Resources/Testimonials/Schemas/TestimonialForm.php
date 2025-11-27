<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Testimonial Information')
                    ->schema([
                        TextInput::make('customer_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Customer Name'),
                        
                        TextInput::make('service')
                            ->maxLength(255)
                            ->helperText('Service the customer received (optional)'),
                        
                        Select::make('rating')
                            ->options([
                                1 => '⭐ 1 Star',
                                2 => '⭐⭐ 2 Stars',
                                3 => '⭐⭐⭐ 3 Stars',
                                4 => '⭐⭐⭐⭐ 4 Stars',
                                5 => '⭐⭐⭐⭐⭐ 5 Stars',
                            ])
                            ->default(5)
                            ->required()
                            ->native(false),
                        
                        Textarea::make('content')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull()
                            ->label('Testimonial'),
                        
                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->helperText('Show on homepage'),
                        
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Show on website'),
                    ])
                    ->columns(2),

                Section::make('Customer Photo (Optional)')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('customer_photo')
                            ->collection('customer_photo')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->maxSize(5120)
                            ->helperText('Optional customer photo'),
                    ]),
            ]);
    }
}