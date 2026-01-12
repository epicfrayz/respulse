<?php
namespace App\Services;

use App\Models\TimerEntity;
use App\Models\ConfigTimer;
use App\Models\TimerSetting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TimerEntityService {

    public function getSettingBosses($timer) {
        $bossesBase = TimerEntity::where("game_id", $timer->game_id)->orderBy('name')->get();
        $configTimer = ConfigTimer::where("timer_id", $timer->id)->first();
        $timerSetting = TimerSetting::where("timer_id", $timer->id)->get();
        $bosses = [];

        foreach ($bossesBase as $key => $value) {
            $newDataBoss = [
                "id" => $value->id,
                "name" => $value->name,
                "image" => asset('storage/' . $value->image),
                "location" => $value->location,
                "respawn" => $value->respawn
            ];
            for($i = 1; $i <= $configTimer->count_servers_in_game; $i++) {
                $newDataBoss["checked"] = false;
                $newDataBoss["index_server"] = $i;
                
                for($indexTimerSetting = 0; $indexTimerSetting < count($timerSetting); $indexTimerSetting++) {
                    if(
                        $timerSetting[$indexTimerSetting]->entity_id == $newDataBoss["id"] && 
                        $timerSetting[$indexTimerSetting]->index_server == $newDataBoss["index_server"]
                    ) {
                        $newDataBoss["checked"] = true;
                        break; 
                    }
                }

                $bosses[] = (object) $newDataBoss;
            }
        }

        $bosses = collect($bosses);
        $bosses = $bosses->sortByDesc('checked', SORT_NUMERIC);

        return $bosses;
    }

    public function getTimerEntities($timerId, $timerHistoryService) {
        $timerEntities = collect([]);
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
                    $timerB->entityId == $boss->id && 
                    $timerB->index_server == $boss->index_server &&
                    $timerB->state
                ) {
                    $state = $timerB->state;
                    $respwan = $timerB->respawn;
                    break;
                } else if(
                    $timerB->entityId == $boss->id && 
                    $timerB->index_server == $boss->index_server
                ) {
                    $state = $timerB->state;
                    $respwan = $timerB->respawn;
                    break;
                }
            }

            $histories = $timerHistoryService->getHistoryEntity($timerId, $boss->id, $boss->index_server);

            $timerEntities->push([
                'name' => $boss->name,
                'bossId' => $boss->id,
                'datetime' => $respwan,
                'order' => Carbon::parse($respwan)->getTimestamp(),
                'location' => $boss->location,
                'respawn' => $boss->respawn,
                'state' => $state,
                'indexServer' => $boss->index_server,
                'image' => asset('storage/' . $boss->image),
                'histories' => $histories
            ]);
        }

        return $timerEntities;
    }

}


