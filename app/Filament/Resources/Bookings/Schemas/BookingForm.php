<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Booking Details')
                    ->schema([
                        Select::make('service_id')
                            ->relationship('service', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $service = \App\Models\Service::find($state);
                                    if ($service) {
                                        $set('duration_display', $service->duration . ' minutes');
                                        $set('price_display', 'AED ' . number_format($service->price, 2));
                                    }
                                }
                            }),
                        
                        Select::make('staff_id')
                            ->relationship('staff', 'name', fn ($query) => $query->where('is_active', true))
                            ->searchable()
                            ->preload()
                            ->helperText('Optional - assign specific staff member'),
                        
                        DatePicker::make('booking_date')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->minDate(now())
                            ->closeOnDateSelection(),
                        
                        TimePicker::make('booking_time')
                            ->required()
                            ->native(false)
                            ->minutesStep(15)
                            ->seconds(false),
                        
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                                'completed' => 'Completed',
                            ])
                            ->default('pending')
                            ->required()
                            ->native(false),
                        
                        TextInput::make('confirmation_code')
                            ->required()
                            ->default(fn () => strtoupper(\Illuminate\Support\Str::random(8)))
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(2),

                Section::make('Customer Information')
                    ->schema([
                        TextInput::make('customer_name')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('customer_email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('customer_phone')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->helperText('Format: +971 XX XXX XXXX'),
                        
                        Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull()
                            ->helperText('Special requests or notes'),
                    ])
                    ->columns(2),
            ]);
    }
}