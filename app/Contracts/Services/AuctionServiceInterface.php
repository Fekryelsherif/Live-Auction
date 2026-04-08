<?php


namespace App\Contracts\Services;

interface AuctionServiceInterface
{
    public function list();

    public function show($id);

    public function store(array $data);

    public function update($id,array $data);

    public function delete($id);

    public function active();

    public function upcoming();

    public function closed();

    public function reposted();

    public function paid();

    public function search($query);

    public function filter($filters);

    public function joinAuction($auctionId,$user);
}
