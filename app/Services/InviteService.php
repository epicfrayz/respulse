<?php
namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\Invite;
use Carbon\Carbon;
use App\Mail\User\InviteMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Timer;
use App\Models\UserTimer;

class InviteService {

    public function getAllInvitesByTimer($timerId) {
        return Invite::where("timer_id", "=", $timerId)->get();
    }

    public function getInvite($email) {
        return Invite::where("email", "=", $email)->first();
    }

    public function create($data) {

        $invite = $this->getInvite($data["email"]);

        if($invite) {
            return $invite;
        }

        $isNotUnique = true;
        $code = "";
        while($isNotUnique){
            $code = bin2hex(openssl_random_pseudo_bytes(16));
            $codeInDB = Invite::where("code", "=", $code)->first();
            if (!$codeInDB) {
                $isNotUnique = false;
            }
        }

        $timer = Timer::findOrFail($data['timerId']);
        
        $invite = Invite::create([
            'code' => $code,
            'create_user_id' => Auth::id(),
            'timer_id' => $data['timerId'],
            'email' => $data['email'],
            'is_active' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        Mail::to( $data['email'] )->send(new InviteMail($timer, $code));

        return $invite;
    }

    public function add($data) {
        $status = "";
        $typeStatus = "danger";

        $codeInDB = Invite::where("code", $data["invite-code"])
            ->where("email", Auth::user()->email)
            ->where("is_active", "!=", true)
            ->first();

        if ($codeInDB) {
            UserTimer::create(["user_id" => Auth::id(), "timer_id" => $codeInDB->timer_id]);
            $codeInDB->is_active = true;
            $codeInDB->save();

            $status = "Вы присоединились к таймеру.";
            $typeStatus = "success";
        } else {
            $status = "Данный код не принадлежит вам.";
        }

        return ["status" => $status, "typeStatus" => $typeStatus];
    }
}