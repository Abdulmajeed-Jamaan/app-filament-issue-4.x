<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(true)
                ->schema([
                    Tabs::make()
                        ->columnSpanFull()
                        ->tabs([
                            Tab::make('Account')->schema([
                                TextInput::make('name')->required(),
                                TextInput::make('email')->email()->required(),
                            ]),
                            Tab::make('Security')->schema([
                                TextInput::make('password')->password()->required(),
                            ]),
                        ]),
                ]),
        ];
    }
}
