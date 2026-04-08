<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProfileRepositoryInterface;
use App\Models\User;

class ProfileRepository implements ProfileRepositoryInterface
{

    public function profile($userId)
    {
        return User::find($userId);
    }

    public function update($userId,array $data)
    {
        return User::where('id', $userId)->update($data);
    }

    public function changePassword($userId,$data)
    {
        return User::where('id', $userId)->update($data);
    }

}