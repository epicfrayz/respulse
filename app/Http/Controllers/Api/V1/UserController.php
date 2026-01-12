<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\TelegramUser;

class UserController extends Controller
{
    public function edit() {
        $user = User::where('users.id', Auth::id())
            ->leftJoin('telegram_users', 'telegram_users.user_id', '=', 'users.id')
            ->select('users.id as userId', 'users.name as userName', 'users.email as userEmail', 'telegram_users.code as telegramUserCode')
            ->first();
        return view('pages.profile.edit', ['user' => $user]);
    }

    public function update(Request $request) {
        $user = Auth::user();
        
        $request->validate([
            'userName' => 'required|string|max:255',
            // 'userEmail' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'telegramUserCode' => 'nullable',
        ]);

        $user->name = $request->userName;
        
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ( $request->telegramUserCode ) {
            $telegramUser = TelegramUser::where('code', '=', $request->telegramUserCode)->first();
            if( !$telegramUser ) {
                dd('ошибка');
            } else {
                $telegramUser->user_id = $user->id;
                $telegramUser->active = true;
                $telegramUser->save();
            }
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Профиль обновлен!');
    }

    public function storeEditTelegram(Request $request) {
        $result = [
            'status' => 'success',
            'data' => ''
        ];
        $request->validate([
            'code' => 'nullable',
        ]);

        $user = Auth::user();

        if ( $request->code ) {
            $telegramUser = TelegramUser::where('code', '=', $request->code)->first();
            if( !$telegramUser ) {
                $result['status'] = 'error';
                $result['data'] = 'Пользователя не существует';
            } else {
                $telegramUser->user_id = $user->id;
                $telegramUser->active = true;
                $telegramUser->save();
                $result['data'] = 'Телеграм бот активирован для вас';
            }
        }

        return response()->json( $result );
    }
}
