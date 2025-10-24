<?php

namespace App\Filament\Resources\Tasks\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Illuminate\Database\Eloquent\Builder;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // 👇 Filter tasks to only those created by the logged-in user
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('user_id', auth()->id());
            })

            // 👇 Columns shown in the table
            ->columns([

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'half',
                        'success' => 'completed',
                    ])
                    ->sortable(),
                    
                TextColumn::make('title')
                    ->label('Title')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->limit(50),

                TextColumn::make('created_at')
                    ->label('Created On')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            
                
            ])

            // 👇 Optional filters
            ->filters([
                TrashedFilter::make(),
            ])

            // 👇 Record-level actions (view/edit)
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            // 👇 Bulk toolbar actions
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
