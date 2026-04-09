<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService; 
    }

    public function getUser()
    {
        return response()->json($this->userService->getAllUsers());
    }

    public function userEdit($id)
    {
        return response()->json($this->userService->getUser($id));
    }

    public function userCreate(UserRequest $request)
    {
        $data = $request->only('name', 'email', 'phone');
        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Generating unique name
            $fileName = time().'-'.$file->getClientOriginalName();   // images/1775574703-test1.png
            //Store file in storage/app/public/images
            $path = $file->storeAs('images', $fileName, 'public');
            //Save path in db
            $data['image'] = $path;
        }
        $this->userService->store($data);
        return response()->json([
            'status' => 200,
            'message' => 'Student Added Successfully!'
        ], 200);
    }

    public function userUpdate(UserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->only('name', 'email', 'phone');
        if ($request->hasFile('image')) {
            // Delete old image
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');
            $data['image'] = $path;
        }
        $this->userService->updateUser($id, $data);
        return response()->json([
            'status' => 200,
            'message' => 'Student Updated Successfully!'
        ], 200);
    }

     public function userDestroy($id)
    {
        $this->userService->deleteUser($id);
        return response()->json([
            'status' => 200,
            'message' => 'User Deleted Successfully!'
        ], 200);
    }
}
