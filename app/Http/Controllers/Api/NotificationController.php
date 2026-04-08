<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\NotificationServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    protected $service;

    public function __construct(NotificationServiceInterface $service)
    {
       $this->service=$service;
    }

    public function index(Request $request)
    {
       $notifications = $this->service->all($request->user()->id);
       return response()->json([
           'message' => 'قائمة الإشعارات',
           'data' => $notifications
       ], 200);
    }

    public function unread(Request $request)
    {
        return response()->json([
            'message' => 'عدد الإشعارات غير المقروءة',
            'data' => [
                'count' => $this->service->unreadCount($request->user()->id)
            ]
        ], 200);
    }

    public function mark($id,Request $request)
    {
       return response()->json([
           'message' => 'تم إشارة الإشعار كمقروء',
           'data' => $this->service->markAsRead($id,$request->user()->id)
       ], 200);
    }

    public function markAll(Request $request)
    {
       return response()->json([
           'message' => 'تم إشارة جميع الإشعارات كمقروءة',
           'data' => $this->service->markAll($request->user()->id)
       ], 200);
    }

    public function destroy($id,Request $request)
    {
       return response()->json([
           'message' => 'تم حذف الإشعار',
           'data' => $this->service->delete($id,$request->user()->id)
       ], 200);
    }




    

}
