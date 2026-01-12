<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\UserEditService;

class UserController extends Controller
{

    public function __construct (
        private UserEditService $userEditService
    ) {
        
    }

    public function edit()
    {
        return view('pages.profile.edit', [
            "user" => $this->userEditService->getCurrent()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'userName' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'telegramUserCode' => 'nullable',
        ]);

        $data = $request->only(['userName', 'password', 'telegramUserCode']);

        $this->userEditService->edit($data);

        return redirect()->route('profile.edit')->with('success', 'Профиль обновлен!');
    }
}
