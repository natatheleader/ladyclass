<?php

namespace App\Filament\Resources\TimeSlots\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TimeSlotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Time Slot Configuration')
                    ->schema([
                        Select::make('day_of_week')
                            ->options([
                                'Sunday' => 'Sunday',
                                'Monday' => 'Monday',
                                'Tuesday' => 'Tuesday',
                                'Wednesday' => 'Wednesday',
                                'Thursday' => 'Thursday',
                                'Friday' => 'Friday',
                                'Saturday' => 'Saturday',
                            ])
                            ->required()
                            ->native(false),
                        
                        TimePicker::make('start_time')
                            ->required()
                            ->native(false)
                            ->seconds(false),
                        
                        TimePicker::make('end_time')
                            ->required()
                            ->native(false)
                            ->seconds(false),
                        
                        Toggle::make('is_available')
                            ->label('Available')
                            ->default(true)
                            ->helperText('Enable/disable this time slot'),
                    ])
                    ->columns(2),
            ]);
    }
}