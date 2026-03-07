<?php

namespace App\Filament\Pages\Auth;


use Filament\Schemas\Schema;

class LoginPage extends \Filament\Auth\Pages\Login
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                $this->getEmailFormComponent()->default('admin@example.com'),
                $this->getPasswordFormComponent()->default('password'),
                $this->getRememberFormComponent(),
            ]);
    }
}