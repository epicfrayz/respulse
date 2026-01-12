<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;
use App\Models\Timer;
use App\Models\UserTimer;
use App\Models\ConfigTimer;
use App\Models\TimerSetting;
use App\Providers\CurrentUserProvider;

class TimerService {

    public function __construct(
        private CurrentUserProvider $userProvider,
    ) {

    }

    public function getTimer($timerId)
    {
        return Timer::findOrFail($timerId);
    }

    public function getTimersByIdUser($userId)
    {
        $timers = DB::table('user_timers')
            ->where("user_timers.user_id", "=", $userId)
            ->join('timers', 'timers.id', '=', 'user_timers.timer_id')
            ->leftJoin('games', 'games.id', '=', 'timers.game_id')
            ->select('timers.id as timerId', 'timers.name as timerName', 'games.name as gameName', 'games.image as gameImage')
            ->get();

        return $timers;
    }

    public function create($data)
    {
        $data["user_id"] = $this->userProvider->getId();

        $game = Game::findOrFail($data["game_id"]);

        $countServersInGame = 1;
        if($game->multiserver && $data["count_servers_in_game"]) {
            $countServersInGame = $data["count_servers_in_game"];
        }
        $data["count_servers_game"] = $countServersInGame;

        $timer = Timer::create($data);

        UserTimer::create([
            "user_id" => $data["user_id"], 
            "timer_id" => $timer->id
        ]);

        ConfigTimer::create([
            "timer_id" => $timer->id, 
            "count_servers_in_game" => $countServersInGame
        ]);
    }

    public function update($data)
    {
        $timerId = $data['timerId'];

        if( isset($data["formType"]) ) {

            if( 
                $data["formType"] == "other" &&
                isset($data["count_servers_game"]) && $data["count_servers_game"]
            ) {
                $this->updateCountServers($timerId, (int) $data["count_servers_game"]);
            }

            if( $data["formType"] == "bosses" ) {
                if(isset($data["boss"]) && count($data["boss"])) {
                    $this->updateBossesByTimer($timerId, $data["boss"]);
                } 
                // Удаляем все записи
                else {
                    TimerSetting::where("timer_id", $timerId)->delete();
                }
            }

            if( $data["formType"] == "users" ) {
                // Удаляем пользователей из таймера
                if( isset($data["deleteUsers"]) ) {
                    $userIds = array_values($data["deleteUsers"]);
                    UserTimer::whereIn('user_id', $userIds)->delete();
                }
            }

        }
    }

    public function updateCountServers($timerId, $countServers)
    {
        $configTimer = ConfigTimer::where("timer_id", $timerId)->first();
        $configTimer->count_servers_in_game = $countServers;
        $configTimer->save();

        $this->updateConfigTimer($timerId, $countServers);
        #TODO обновить показ сущностей после изменений кол-во серверов
    }

    public function updateConfigTimer($timerId, $countServers)
    {
        $timer = Timer::findOrFail($timerId);
        $timer->count_servers_game = $countServers;
        $timer->save();
    }

    public function updateBossesByTimer($timerId, $bosses) {
        $timerSetting = TimerSetting::where("timer_id", $timerId)->get();
        $newSetting = [];
        $deleteSetting = [];

        // Если у нас нет сохраненых настроек
        if( !count($timerSetting->toArray()) ) {
            $newSetting = $bosses;
        } else {

            foreach($bosses as $boss) {
                $is_search = false;
                $baseDataBoss = explode("_", $boss);
                $indexServer = $baseDataBoss[0];
                $idBoss = $baseDataBoss[1];

                foreach ($timerSetting as $key => $value) {
                    if($idBoss == $value->entity_id && $indexServer == $value->index_server) {
                        $is_search = true;
                        break;
                    }
                }
                if(!$is_search) {
                    $newSetting[] = $boss;
                }
            }

        }

        foreach ($timerSetting as $key => $value) {
            $is_search = false;

            foreach($bosses as $boss) {
                $baseDataBoss = explode("_", $boss);
                $indexServer = $baseDataBoss[0];
                $idBoss = $baseDataBoss[1];
                if($idBoss == $value->entity_id && $indexServer == $value->index_server) {
                    $is_search = true;
                    break;
                }
            }

            if(!$is_search) {
                $deleteSetting[] = $value->id;
            }
        }


        foreach ($newSetting as $key => $value) {
            $baseDataBoss = explode("_", $value);
            $indexServer = $baseDataBoss[0];
            $idBoss = $baseDataBoss[1];
            if($idBoss && $indexServer) {
                TimerSetting::create([
                    "timer_id" => $timerId,
                    "entity_id" => $idBoss,
                    "index_server" => $indexServer
                ]);
            }
        }

        foreach ($deleteSetting as $key => $value) {
            TimerSetting::where("id", $value)->delete();
        }
    }

    public function delete($timerId) {
        Timer::findOrFail($timerId)->delete();
    }
}