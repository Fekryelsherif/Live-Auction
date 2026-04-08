<?php

namespace App\Services;

use App\Contracts\Services\ProfileServiceInterface;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class ProfileService implements ProfileServiceInterface
{

 public function profile($userId)
 {
  return User::findOrFail($userId);
 }

 public function update($userId,array $data)
 {
    $user = User::findOrFail($userId);

    $user->update($data);

    return $user;
 }

 public function changePassword($userId,$data)
 {
    $user = User::findOrFail($userId);

    if(!Hash::check($data['old_password'],$user->password)){
       throw new Exception('Wrong password');
    }

    $user->update([
      'password'=>bcrypt($data['new_password'])
    ]);

    return true;
 }

}