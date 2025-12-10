<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('sec')
                    ->minItems(1)
                    ->defaultItems(1)
                    ->required()
                    ->columnSpanFull()
                    ->extraItemActions([
                        Action::make('fields options')
                            ->slideOver()
                            ->color('warning')
                            ->tooltip('more field options')
                            ->icon('heroicon-m-cog')
                            ->modalIcon('heroicon-m-cog')
                            ->modalHeading(fn(Repeater $component, $arguments) => $component->getItemState($arguments['item'])['title'])
                            ->schema([
                                Textarea::make('desc')
                                    ->nullable(),
                            ])
                    ])
                    ->schema(function () {
                        return [
                            TextInput::make('title')
                                ->required()
                        ];
                    }),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
            ]);
    }
}
