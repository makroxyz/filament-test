<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test')
                ->arguments(['user' => $this->record])
                ->disabled(fn ($arguments) => var_dump(get_class($arguments['user']))),
            DeleteAction::make(),
        ];
    }
}
