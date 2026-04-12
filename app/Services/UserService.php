<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Traits\UploadImageTrait;
use Illuminate\Support\Facades\Storage;

class UserService 
{
    use UploadImageTrait;
    
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    public function getUser($id)
    {
        return $this->userRepository->findById($id);
    }

    public function store($request)
    {
        $data = $request->only('name', 'email', 'phone');
        $data['password'] = '';
        // Handle Image
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'));
        }
        return $this->userRepository->create($data);
    }

    public function updateUser($id, $request)
    {
        $user = $this->userRepository->findById($id);
        $data = $request->only('name', 'email', 'phone');
        // Handle Image
        if ($request->hasFile('image')) {
            $this->deleteImage($user->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        }
        return $this->userRepository->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->userRepository->delete($id);
    }
}