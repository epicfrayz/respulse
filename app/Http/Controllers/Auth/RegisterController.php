<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Models\Invite;
use App\Models\UserTimer;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->assignRole("user");

        // Если есть инвайт
        if(isset($data["code"]) && $data["code"] != "") {
            // DB::enableQueryLog();
            $codeInDB = Invite::where("code", $data["code"])
                ->where("email", $data['email'])
                ->where("is_active", "!=", true)
                ->first();
                // dd(DB::getQueryLog());
            // dd(
            //     $data["code"], 
            //     $data['email'],
            //     $codeInDB
            // );
            if ($codeInDB) {
                UserTimer::create(["user_id" => $user->id, "timer_id" => $codeInDB->timer_id]);
                $codeInDB->is_active = true;
                $codeInDB->save();
            } else {
                // вернуть ошибку 
                // код не совпадает с email
            }
        }

        return $user;
    }
}
