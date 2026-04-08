<?php

namespace App\Repositories;

use App\Contracts\Repositories\CustomerManagementRepositoryInterface;
use App\Models\User;

class CustomerManagementRepository implements CustomerManagementRepositoryInterface
{
    public function create(array $data) {
        return User::create($data);
    }
   public function list(int $per_page = 6)
    {
        return User::latest()->paginate($per_page);
    }

   public function show($id)
   {
       return User::find($id);
   }

   public function update($id, array $data)
   {
       return User::where('id', $id)->update($data);
   }

   public function destroy($id)
   {
       return User::where('id', $id)->delete();
   }
}