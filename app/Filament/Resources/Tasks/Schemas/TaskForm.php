<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('title')
                    ->label('Task Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Task Description')
                    ->rows(4)
                    ->nullable(),

                Forms\Components\Select::make('status')
                    ->label('Task Status')
                    ->options([
                        'pending' => 'Pending',
                        'half' => '50% Completed',
                        'completed' => 'Completed',
                    ])
                    ->default('pending')
                    ->required()
                    ->native(false), // ✅ comma here, not semicolon

                // 👇 Hidden field to store the logged-in user's ID
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }
}
