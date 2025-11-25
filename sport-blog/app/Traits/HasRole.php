<?php

namespace App\Traits;

trait HasRole
{
    public function isAdmin(): bool
    {
        return $this->role === 1;
    }

    public function isEditor(): bool
    {
        return $this->role === 2;
    }

    public function canEditArticles(): bool
    {
        return in_array($this->role, [1, 2]); // admin và editor đều được
    }
}