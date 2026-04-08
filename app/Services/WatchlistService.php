<?php

namespace App\Services;

use App\Contracts\Repositories\WatchlistRepositoryInterface;
use App\Contracts\Services\WatchlistServiceInterface;

class WatchlistService implements WatchlistServiceInterface
{

    protected $repo;

    public function __construct(WatchlistRepositoryInterface $repo)
    {
        $this->repo=$repo;
    }

    public function add($userId,$auctionId)
    {
        return $this->repo->add($userId,$auctionId);
    }

    public function remove($userId,$auctionId)
    {
        return $this->repo->remove($userId,$auctionId);
    }

    public function list($userId)
    {
        return $this->repo->getUserWatchlist($userId);
    }

}