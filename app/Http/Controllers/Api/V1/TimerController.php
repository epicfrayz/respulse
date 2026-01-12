<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Game;
use App\Models\UserTimer;
use App\Models\ConfigTimer;
use App\Models\Timer;
use Illuminate\Support\Facades\Log;
use App\Models\Invite;
use App\Models\TimerEntity;
use App\Models\TimerSetting;

class TimerController extends Controller
{
    public function getTimers() {
        // start только для теста
        // $user = auth('api')->user();
        $user = (object) ['id' => 2];
        //  end только для теста
        $timers = [];

        if( $user ) {
            $timers = DB::table('user_timers')
                ->where("user_timers.user_id", "=", $user->id)
                ->join('timers', 'timers.id', '=', 'user_timers.timer_id')
                ->leftJoin('games', 'games.id', '=', 'timers.game_id')
                ->select('timers.id as timerId', 'timers.name as timerName', 'games.name as gameName', 'games.image as gameImage', 'games.multiserver as multiserver')
                ->get();

            foreach ($timers as $key => $value) {
                $timers[$key]->gameImage = asset('storage/' . $timers[$key]->gameImage);
            }
        }
        

        return response()->json($timers);
    }

    public function getTimerElements(Request $request) {
        $timerId = $request->id;
        $timerElements = [];

        if($timerId) {
            $timerInfo = Timer::findOrFail($timerId);

            $bossesBase = TimerEntity::where("game_id", $timerInfo->game_id)
                ->orderBy('name')
                ->get();

            $timerSetting = TimerSetting::where("timer_id", $timerInfo->id)->get();

            Log::debug( $bossesBase );
            Log::debug( $timerSetting );
            foreach ($bossesBase as $key => $value) {
                $newDataBoss = [
                    "id" => $value->id,
                    "name" => $value->name,
                    "image" => asset('storage/' . $value->image),
                    "location" => $value->location,
                    "respawn" => $value->respawn
                ];

                for($i = 1; $i <= $timerInfo->count_servers_game; $i++) {
                    $newDataBoss["checked"] = false;
                    $newDataBoss["indexServer"] = $i;
                    
                    for($indexTimerSetting = 0; $indexTimerSetting < count($timerSetting); $indexTimerSetting++) {
                        if(
                            $timerSetting[$indexTimerSetting]->entity_id == $newDataBoss["id"] && 
                            $timerSetting[$indexTimerSetting]->index_server == $newDataBoss["indexServer"]
                        ) {
                            $newDataBoss["checked"] = true;
                            break; 
                        }
                    }

                    $timerElements[] = (object) $newDataBoss;
                }
            }
        }

        return response()->json($timerElements);
    }

    public function getTimerItems(Request $request) {
        $timerId = $request->timerId;
        $timer = Timer::findOrFail($timerId);
        $game = Game::findOrFail($timer->game_id);
        $timerInfo = [
            'id' => $timerId,
            'nameTimer' => $timer->name,
            'nameGame' => $game->name,
            'gameImage' => asset('storage/' . $game->image),
            'count_servers_game' => $timer->count_servers_game,
            'timerItems' => collect([])
        ];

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

                $timerInfo['timerItems']->push([
                    'name' => $boss->name,
                    'bossId' => $boss->id,
                    'datetime' => $respwan,
                    'order' => Carbon::parse($respwan)->getTimestamp(),
                    'location' => $boss->location,
                    'respawn' => $boss->respawn,
                    'state' => $state,
                    'indexServer' => $boss->index_server,
                    'image' => asset('storage/' . $boss->image)
                ]);
            }
        }

        // Log::debug( $timerInfo );

        return $timerInfo;
    }

    public function getGames(Request $request) {
        $games = Game::all();
        
        // Log::debug( $games );

        return response()->json($games);
    }

    public function store (Request $request) {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'game_id' => 'required|int'
        ]);

        $result = [
            'status' => 200,
            'timer' => []
        ];

        $data = $request->all();
        // start только для теста
        // $user_id = Auth::id();
        $user_id = 2;
        $data["user_id"] = $user_id;

        // if( !Auth::check() ) {
        //     return redirect()->route('dashboard.timer.index')->with('status', 'auth!');
        // }
        
        //  end только для теста
        
        $game = Game::findOrFail($data["game_id"]);
        if( !$game ) {
            return redirect()->route('dashboard.timer.index')->with('status', 'game not!');
        }

        $countServersInGame = 1;
        
        if($game->multiserver && $data["count_servers_in_game"]) {
            $countServersInGame = $data["count_servers_in_game"];
        }

        $data["count_servers_game"] = $countServersInGame;

        $timer = Timer::create($data);
        UserTimer::create(["user_id" => $user_id, "timer_id" => $timer->id]);

        ConfigTimer::create(["timer_id" => $timer->id, "count_servers_in_game" => $countServersInGame]);

        $result['timer'] = $data;

        return $result;
    }

    public function updateTimer(Request $request) {
        $request->validate([
            'count_servers_game' => 'min:1'
        ]);


        $timerId = $request->id;
        $timer = Timer::findOrFail($timerId);

        // Сохраняем кол-во серверов
        if($request->count_servers_game) {
            $configTimer = ConfigTimer::where("timer_id", $timerId)->first();
            $configTimer->count_servers_in_game = (int) $request->count_servers_game;
            $configTimer->save();
        }

        $timer->update(['count_servers_game' => $request->count_servers_game]);



        Log::debug( $request->all() );
        return $request->all();
    }

    public function inviteAdd(Request $request) {
        $result = [
            'status' => 200,
            'message' => '',
            'timer' => []
        ];
        $formData = $request->all();


        if(Auth::id() && $formData["inviteCode"]) {
            $codeInDB = Invite::where("code", $formData["inviteCode"])
                ->where("email", Auth::user()->email)
                ->where("is_active", "!=", true)
                ->first();

            // совпадает код и email или нет
            if ($codeInDB) {
                // Является данный пользователь участником данного таймера или нет
                $userTimer = UserTimer::where('user_id', '=', Auth::id())->where('timer_id', '=', $codeInDB->timer_id)->first();
                if($userTimer) {
                    $result['message'] = "Вы уже присоединились к этому таймеру.";
                } else {
                    UserTimer::create(["user_id" => Auth::id(), "timer_id" => $codeInDB->timer_id]);
                    $codeInDB->is_active = true;
                    $codeInDB->save();

                    $result['message'] = "Вы присоединились к таймеру.";
                }
                
            } else {
                // вернуть ошибку 
                // код не совпадает с email
                $result['status'] = 500;
                $result['message'] = "Данный код не принадлежит вам.";
            }
        } else {
            $result['status'] = 500;
            $result['message'] = "code пуст";
        }

        return $result;
    }
}
