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
       $this->authorize('viewAny', User::class);
       $customers = $this->service->list();
       return response()->json([
           'message' => 'قائمة العملاء',
           'data' => $customers
       ], 200);
    }

    public function show($id)
    {
       $this->authorize('view', User::findOrFail($id));
       $customer = $this->service->show($id);
       return response()->json([
           'message' => 'تفاصيل العميل',
           'data' => $customer
       ], 200);
    }

    public function store(Request $request)
    {
       $this->authorize('create', User::class);
       $validated = $request->validate([
           'fname' => 'required|string|max:255',
           'lname' => 'required|string|max:255',
           'phone' => 'nullable|string|max:20',
           'address' => 'nullable|string|max:255',
           'email' => 'required|email|unique:users,email',
           'password' => 'required|string|min:8|confirmed',
           'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
       ]);
       if ($request->hasFile('profile_image')) {
           $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
       }
       $validated['password'] = bcrypt($validated['password']);
       $validated['role'] = 'customer';
       $customer = $this->service->create($validated);
       return response()->json([
           'message' => 'تم إنشاء العميل بنجاح',
           'data' => $customer
       ], 201);
    }

   public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);
        $validated = $request->validate([
            'fname' => 'sometimes|string|max:255',
            'lname' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:255',
           'email' => ['sometimes','email',Rule::unique('users')->ignore($user->id),],
            'password' => 'sometimes|string|min:8|confirmed',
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
       $this->authorize('delete', User::findOrFail($id));
       $customer = $this->service->delete($id);
       return response()->json([
           'message' => 'تم حذف العميل بنجاح',
           'data' => $customer
       ], 200);
    }

}
