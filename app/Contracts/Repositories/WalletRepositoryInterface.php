<?php

namespace App\Contracts\Repositories;

interface WalletRepositoryInterface
{

    public function getUserWalletForUpdate($userId);

    public function increaseBalance($walletId, $amount);

    public function decreaseBalance($walletId, $amount);

    public function create($data);

    public function display();

    public function find($id);

    public function update ($id , $data);

    public function destroy($id);

    public function findByUserId($userId);


}
