<?php

namespace App\Filament\Desk\TodoItemResource\Pages;

use App\Filament\Desk\TodoItemResource;
use Filament\Resources\Pages\CreateRecord as BasePage;

class CreateRecord extends BasePage
{
    protected static string $resource = TodoItemResource::class;
}
