<?php

namespace App\Filament\Desk\TodoItemResource\Pages;

use App\Filament\Desk\TodoItemResource;
use Filament\Resources\Pages\EditRecord as BasePage;

class EditRecord extends BasePage
{
    protected static string $resource = TodoItemResource::class;
}
