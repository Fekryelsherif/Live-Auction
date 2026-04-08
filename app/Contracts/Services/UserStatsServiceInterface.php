<?php

namespace App\Contracts\Services;

interface UserStatsServiceInterface
{
    public function stats($userId);
}