<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\AuctionServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auction\StoreAuctionRequest;
use App\Http\Requests\Auction\UpdateAuctionRequest;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuctionController extends Controller
{
        protected $service;

    public function __construct(AuctionServiceInterface $service)
    {
       $this->service=$service;
    }


    public function index()
    {
       $auctions = $this->service->list();

         return response()->json([
          'message'=>'قائمة المزادات',
          'data'=>$auctions
         ],200);
    }

    public function show($id)
    {
       $auction = $this->service->show($id);
       return response()->json([
        'message'=>'تفاصيل المزاد',
        'data'=>$auction
       ],200);
    }

    public function store(StoreAuctionRequest $request)
    {

        $this->authorize('create',Auction::class);

         $auction = $this->service->store([
        ...$request->validated(),
        'created_by'=>auth()->id()
        ]);
        return response()->json([
            'message'=>'تم إنشاء المزاد بنجاح',
            'data'=>$auction
        ],201);
    }


    public function update(UpdateAuctionRequest $request,$id)
  {

    $auction = Auction::findOrFail($id);

    $this->authorize('update',$auction);

    $validated = $request->validated();

    if ($request->hasFile('image')) {

    if ($auction->image) {
    Storage::disk('public')->delete($auction->image);
    }

    $path = $request->file('image')->store('auctions', 'public');
    $validated['image'] = $path;
    }

    $auction = $this->service->update($id,$validated);

    return response()->json([
    'message'=>'تم تحديث المزاد بنجاح',
    'data'=>$auction
    ],200);
}
    public function destroy($id)
    {
        $auction = Auction::findOrFail($id);
        $this->authorize('delete',$auction);
        $auction = $this->service->delete($id);
        return response()->json([
         'message'=>'تم حذف المزاد بنجاح',
        ],200);
    }

    public function active()
    {
       $auctions = $this->service->active();
       return response()->json([
        'message'=>'قائمة المزادات النشطة',
        'data'=>$auctions
       ],200);

    }

    public function upcoming()
    {
      $auctions = $this->service->upcoming();
      return response()->json([
        'message'=>'قائمة المزادات القادمة',
        'data'=>$auctions
      ],200);
    }

    public function closed()
    {
       $auctions = $this->service->closed();
       return response()->json([
        'message'=>'قائمة المزادات المغلقة',
        'data'=>$auctions
       ],200);

    }

    public function reposted()
    {
       $auctions = $this->service->reposted();
       return response()->json([
        'message'=>'قائمة المزادات المُعاد نشرها',
        'data'=>$auctions
       ],200);

    }

    public function paid()
    {
       $auctions = $this->service->paid();
       return response()->json([
        'message'=>'قائمة المزادات المدفوعة',
        'data'=>$auctions
       ],200);

    }

    public function search(Request $request)
    {
        $query = $request->query('query');

        $auctions = $this->service->search($query);
        return response()->json([
            'message'=>'نتائج البحث',
            'data'=>$auctions
        ],200);
    }

    public function filter()
    {
        $filters=request()->only(['status','start_time','end_time','min_price','max_price']);
        $auctions = $this->service->filter($filters);
        return response()->json([
            'message'=>'نتائج التصفية',
            'data'=>$auctions
        ],200);
    }

    public function join($id)
    {
        $auction=$this->service->joinAuction($id,auth()->user());
       return response()->json([
        'message'=>'تم الانضمام للمزاد بنجاح',
        'auction'=>$auction,
       ]);
    }

}
