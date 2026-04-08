<?php

namespace App\Contracts\Services;

interface ProfileServiceInterface
{
 public function profile($userId);
 public function update($userId,array $data);
 public function changePassword($userId,$data);
}
