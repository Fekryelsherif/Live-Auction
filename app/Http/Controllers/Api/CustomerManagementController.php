<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\CustomerManagementServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CustomerManagementController extends Controller
{

    protected $service;

    public function __construct(CustomerManagementServiceInterface $service)
    {
       $this->service=$service;
    }

    public function index()
    {
       $customers = $this->service->list();
       return response()->json([
           'message' => 'قائمة العملاء',
           'data' => $customers
       ], 200);
    }

    public function show($id)
    {
       $customer = $this->service->show($id);
       return response()->json([
           'message' => 'تفاصيل العميل',
           'data' => $customer
       ], 200);
    }

    public function store(Request $request)
    {
       $customer = $this->service->create($request->all());
       return response()->json([
           'message' => 'تم إنشاء العميل بنجاح',
           'data' => $customer
       ], 201);
    }

   public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'fname' => 'sometimes|string|max:255',
            'lname' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:255',
           'email' => ['sometimes','email',Rule::unique('users')->ignore($user->id),],
            'password' => 'sometimes|string|min:6|confirmed',
            'profile_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::findOrFail($id);

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $path = $request->file('profile_image')->store('profiles', 'public');
            $validated['profile_image'] = $path;
    }

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'تم تحديث بيانات المستخدم بنجاح',
            'data' => $user
        ], 200);
    }

    public function destroy($id)
    {
       $customer = $this->service->delete($id);
       return response()->json([
           'message' => 'تم حذف العميل بنجاح',
           'data' => $customer
       ], 200);
    }

}
