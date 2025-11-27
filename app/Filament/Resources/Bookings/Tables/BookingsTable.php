<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('confirmation_code')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Confirmation code copied!')
                    ->fontFamily('mono')
                    ->weight('bold'),
                
                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('customer_phone')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-phone'),
                
                TextColumn::make('service.name')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('staff.name')
                    ->badge()
                    ->color('gray')
                    ->default('Not assigned')
                    ->sortable(),
                
                TextColumn::make('booking_date')
                    ->date('d M Y')
                    ->sortable(),
                
                TextColumn::make('booking_time')
                    ->time('H:i')
                    ->sortable(),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        'completed' => 'info',
                    })
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('booking_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                    ])
                    ->multiple(),
                
                SelectFilter::make('service_id')
                    ->relationship('service', 'name')
                    ->label('Service')
                    ->multiple()
                    ->preload(),
                
                Filter::make('booking_date')
                    ->form([
                        DatePicker::make('from')
                            ->native(false),
                        DatePicker::make('until')
                            ->native(false),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($query, $date) => $query->whereDate('booking_date', '>=', $date))
                            ->when($data['until'], fn ($query, $date) => $query->whereDate('booking_date', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'confirmed']);
                        Notification::make()
                            ->title('Booking Confirmed')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Booking $record) => $record->status === 'pending'),
                
                Action::make('cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'cancelled']);
                        Notification::make()
                            ->title('Booking Cancelled')
                            ->warning()
                            ->send();
                    })
                    ->visible(fn (Booking $record) => in_array($record->status, ['pending', 'confirmed'])),
                
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}