<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('Customer Name'),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->label('Email Address'),

                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->label('Phone Number'),

                Forms\Components\Textarea::make('address')
                    ->label('Address'),
            ]);
    }
}
