<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Services\UserService;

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
        return response()->json($request->all());
        $this->userService->store($request->only('name', 'email', 'phone'));
        return response()->json([
            'status' => 200,
            'message' => 'Student Added Successfully!'
        ], 200);
    }

    public function userUpdate(UserRequest $request, $id)
    {
        $this->userService->updateUser($id, $request->only('name', 'email', 'phone'));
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
