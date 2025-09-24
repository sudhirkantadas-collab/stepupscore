<?php

namespace App\Filament\Consumer\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use App\Models\Event; // adjust if your events model has a different name
use Carbon\Carbon;

class UpcomingEventsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Upcoming Events & Deadlines';

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                Event::query()
                    ->whereDate('date', '>=', Carbon::today()) // only future events
                    ->orderBy('date', 'asc')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Event')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date('M d, Y'),
            ]);
    }
}
