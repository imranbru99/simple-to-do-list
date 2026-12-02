<?php

namespace App\Filament\Desk\TodoItemResource\Pages;

use App\Filament\Desk\TodoItemResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = TodoItemResource::class;
}
