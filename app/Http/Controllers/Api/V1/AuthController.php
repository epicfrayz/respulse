<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Предоставленные учетные данные не соответствуют нашим записям.',
        ])->onlyInput('email');
    }

    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function getUser(Request $request){
        $user = DB::table('users')
            ->where('users.id', '=', Auth::id())
            ->leftJoin('telegram_users', 'telegram_users.user_id', '=', 'users.id')
            ->select('users.id as id', 'users.name as name', 'users.email as email', 'telegram_users.active as telegramActive')
            ->first();

        return response()->json($user);
    }

    public function me()
    {

        return response()->json(auth()->user());
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    public function getTimers() {
        $user = auth('api')->user();
        $timers = [];

        if( $user ) {
            $timers = DB::table('user_timers')
                ->where("user_timers.user_id", "=", $user->id)
                ->join('timers', 'timers.id', '=', 'user_timers.timer_id')
                ->leftJoin('games', 'games.id', '=', 'timers.game_id')
                ->select('timers.id as timerId', 'timers.name as timerName', 'games.name as gameName', 'games.image as gameImage', 'games.multiserver as multiserver')
                ->get();
        }
        

        return response()->json($timers);
    }

    public function getTimerItems(Request $request) {
        $timerId = $request->timerId;
        $timer = collect([]);

        if($timerId) {
            
            $timerBase = DB::table('timer_items')
                ->where('timer_id', "=", $timerId)
                ->orderBy("state", 'asc')
                ->orderBy("respawn", 'desc')
                ->get();

            $bosses = DB::table('timer_settings')
                ->where('timer_id', '=', $timerId)
                ->join('timer_entities', 'timer_entities.id', '=', 'timer_settings.entity_id')
                ->get();
            
            foreach($bosses as $boss) {
                $respwan = null;
                $state = false;
                foreach($timerBase as $timerB) {
                    if(
                        $timerB->bossId == $boss->id && 
                        $timerB->index_server == $boss->index_server &&
                        $timerB->state
                    ) {
                        $state = $timerB->state;
                        $respwan = $timerB->respawn;
                        break;
                    } else if(
                        $timerB->bossId == $boss->id && 
                        $timerB->index_server == $boss->index_server
                    ) {
                        $state = $timerB->state;
                        $respwan = $timerB->respawn;
                        break;
                    }
                }

                $timer->push([
                    'name' => $boss->name,
                    'bossId' => $boss->id,
                    'datetime' => $respwan,
                    'order' => Carbon::parse($respwan)->getTimestamp(),
                    'location' => $boss->location,
                    'respawn' => $boss->respawn,
                    'state' => $state,
                    'indexServer' => $boss->index_server,
                    'image' => $boss->image
                ]);
            }
        }

        return $timer;
    }
}
