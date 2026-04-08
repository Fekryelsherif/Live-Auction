<?php

namespace App\Contracts\Repositories;

interface AuctionRepositoryInterface
{
    public function paginate($perPage=6);

    public function find($id);

    public function create(array $data);

    public function update($id,array $data);

    public function delete($id);

    public function active();

    public function upcoming();

    public function paid();

    public function closed();

    public function reposted();

    public function search($query);

    public function filter($filters);
}
