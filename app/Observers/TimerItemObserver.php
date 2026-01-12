<?php

namespace App\Observers;

use App\Models\TimerItem;
use Illuminate\Support\Facades\Auth;
use App\Models\TimerHistory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TimerItemObserver
{
    /**
     * Handle the TimerItem "created" event.
     */
    public function created(TimerItem $timerItem): void
    {
        Log::debug('create.');
        $this->logAction($timerItem, 'create');
    }

    /**
     * Handle the TimerItem "updated" event.
     */
    public function updated(TimerItem $timerItem): void
    {
        $this->logAction($timerItem, 'updated');
    }

    /**
     * Handle the TimerItem "deleted" event.
     */
    public function deleted(TimerItem $timerItem): void
    {
        $this->logAction($timerItem, 'clear');
    }

    /**
     * Handle the TimerItem "restored" event.
     */
    public function restored(TimerItem $timerItem): void
    {
        //
    }

    /**
     * Handle the TimerItem "force deleted" event.
     */
    public function forceDeleted(TimerItem $timerItem): void
    {
        //
    }

    protected function logAction(TimerItem $timerItem, string $action)
    {
        $changes = [];
        $oldData = null;
        $newData = null;

        $userId = Auth::id();
        if( !$userId ) {
            auth()->loginUsingId(1);
        }
        $user = Auth::user();

        $oldData = $timerItem->getOriginal();
        $newData = $timerItem->getAttributes();
        $changes = $this->getChangesDescription($oldData, $newData);

        $textChanges = "";
        $textChanges .= Carbon::now();
        $textChanges .= " пользователь " . $user->name;
        if( isset($oldData['respawn']) ){
            $textChanges .= " изменил время респавна с " . $oldData['respawn'];
        }
        if( isset($newData['respawn']) ) {
            $textChanges .= " на " . $newData['respawn'];
        }

        TimerHistory::create([
            'timer_id' => $timerItem->timer_id,
            'entity_id' => $timerItem->entityId,
            "index_server" => $timerItem->index_server,
            'user_id' => Auth::id() ?? 1,
            'action' => $action,
            'old_data' => $oldData,
            'new_data' => $newData,
            'changes' => $changes ? implode(', ', $changes) : null,
            'text_changes' => $textChanges
        ]);

        if($userId == 1) {
            auth()->logout();
        }
    }

    protected function getChangesDescription(array $oldData, array $newData): array
    {
        $changes = [];
        
        foreach ($newData as $key => $value) {
            if ($key === 'updated_at') continue;
            
            if (array_key_exists($key, $oldData)) {
                if ($oldData[$key] != $value) {
                    $changes[] = "{$key} изменено с '{$oldData[$key]}' на '{$value}'";
                }
            } else {
                $changes[] = "{$key} установлено в '{$value}'";
            }
        }

        return $changes;
    }
}
