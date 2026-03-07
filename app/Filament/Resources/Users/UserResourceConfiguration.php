<?php

namespace App\Filament\Resources\Users;

use Filament\Resources\ResourceConfiguration;

class UserResourceConfiguration extends ResourceConfiguration
{
    protected bool $isAdmin = false;

    protected bool $isActive = false;

    protected ?string $navigationLabel = null;

    public function active(bool $condition = true): static
    {
        $this->isActive = $condition;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function admin(bool $condition = true): static
    {
        $this->isAdmin = $condition;

        return $this;
    }

    public function isAdmin(): bool
    {
        return $this->isAdmin;
    }

    public function navigationLabel(string $label): static
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function getNavigationLabel(): ?string
    {
        return $this->navigationLabel;
    }
}