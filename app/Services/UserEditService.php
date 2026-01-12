<?php
namespace App\Services;

use App\Providers\CurrentUserProvider;
use App\Models\User;
use App\Models\TelegramUser;

class UserEditService {

    public function __construct(
        private CurrentUserProvider $userProvider
    ) {
    }

    public function getCurrent()
    {
        return User::where('users.id', $this->userProvider->getId())
            ->leftJoin('telegram_users', 'telegram_users.user_id', '=', 'users.id')
            ->select('users.id as userId', 'users.name as userName', 'users.email as userEmail', 'telegram_users.active as telegramIsActive')
            ->first();
    }

    public function edit($data) {
        $user = $this->userProvider->getUser();

        if(isset($data['userName']) && $data['userName']) {
            $user->name = $data['userName'];
        }
        
        if(isset($data['password']) && $data['password']) {
            $user->password = Hash::make($data['password']);
        }
        
        if(isset($data['telegramUserCode']) && $data['telegramUserCode']) {
            $telegramUser = TelegramUser::where('code', '=', $data['telegramUserCode'])->first();
            if( !$telegramUser ) {
                return redirect()->route('profile.edit')->with('isTelegramUserCode', 'Ошибка в данных!');
            } else {
                $telegramUser->user_id = $user->id;
                $telegramUser->active = true;
                $telegramUser->save();
            }
        }

        $user->save();
    }

}