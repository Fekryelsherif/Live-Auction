<?php

namespace App\Contracts\Repositories;

interface ProfileRepositoryInterface
{
    public function profile($userId);
    public function update($userId,array $data);
    public function changePassword($userId,$data);
}
