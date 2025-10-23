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

                // 👇 Hidden field to store the logged-in user's ID
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),
            ]);
    }
}
