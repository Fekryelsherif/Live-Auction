<?php

namespace App\Repositories;

use App\Contracts\Repositories\AuctionRepositoryInterface;
use App\Models\Auction;

class AuctionRepository implements AuctionRepositoryInterface
{

    public function paginate($perPage=6)
    {
      return Auction::latest()->paginate($perPage);
    }

    public function find($id)
    {
       return Auction::findOrFail($id);
    }

    public function create(array $data)
    {
       return Auction::create($data);
    }

    public function update($id,array $data)
    {
        $auction=Auction::findorfail($id);
        $auction->update($data);
        return $auction;
    }

    public function delete($id)
    {
       return $this->find($id)->delete();
    }

    public function active()
    {
        return Auction::active()
        ->paginate(6);
    }

    public function upcoming()
    {
        return Auction::upcoming()
        ->paginate(6);
    }

    public function closed()
    {
        return Auction::closed()
        ->paginate(6);
    }

    public function reposted()
    {
        return Auction::reposted()
        ->paginate(6);
    }

    public function paid()
    {
        return Auction::paid()
        ->paginate(6);
    }

    // Additional methods for filtering and sorting can be added here

    public function search($query)
    {
        return Auction::where('title', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->paginate(6);
    }

        public function filter($filters)
        {
            $query = Auction::query();

            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (isset($filters['start_time'])) {
                $query->where('start_time', '>=', $filters['start_time']);
            }

            if (isset($filters['end_time'])) {
                $query->where('end_time', '<=', $filters['end_time']);
            }

            if(isset($filters['min_price'])) {
                $query->where('start_price', '>=', $filters['min_price']);
            }

            if(isset($filters['max_price'])) {
                $query->where('start_price', '<=', $filters['max_price']);
            }

             if (isset($filters['sort_by'])) {
                $sortDirection = $filters['sort_direction'] ?? 'asc';
                $query->orderBy($filters['sort_by'], $sortDirection);
            }

             return $query->paginate(6);
        }






}