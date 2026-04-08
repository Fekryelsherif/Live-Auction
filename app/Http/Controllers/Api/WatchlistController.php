<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\WatchlistServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{

    protected $service;

    public function __construct(WatchlistServiceInterface $service)
    {
       $this->service=$service;
    }

    public function store(Request $request)
    {
        $request->validate([
            'auction_id'=>'required|exists:auctions,id|integer'
        ]);
        $watchlist=$this->service->add(
            $request->user()->id,
            $request->auction_id
        );
        return response()->json([
            'message'=>'تم إضافة المزاد للمفضلة بنجاح',
            'data'=>$watchlist
        ],200);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'auction_id'=>'required|exists:auctions,id|integer'
        ]);
        $watchlist=$this->service->remove(
            $request->user()->id,
            $request->auction_id
        );
        return response()->json([
            'message'=>'تم حذف المزاد من المفضلة بنجاح',
            'data'=>$watchlist
        ]);
    }

    public function index(Request $request)
    {
        $watchlists=$this->service->list($request->user()->id);
       return response()->json([
           'message'=>'تم عرض المفضلة بنجاح',
           'data'=>$watchlists
       ],200);
    }

}