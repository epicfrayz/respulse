<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\TimerService;
use App\Services\UserService;
use App\Services\InviteService;
use App\Services\TelegramService;
use App\Services\TimerEntityService;
use App\Services\GameService;
use App\Services\TimerHistoryService;
use App\Services\TimerItemService;
use App\Services\NotificationService;
use App\Providers\CurrentUserProvider;
use App\Models\Timer;



class TimerController extends Controller {

    public function __construct(
        private CurrentUserProvider $userProvider,
        private TimerService $timerService,
        private InviteService $inviteService, 
        private TimerHistoryService $timerHistoryService,
        private TimerItemService $timerItemService
    ) {

    }

    public function index()
    {
        return view('pages.timer.index', [
            'pageTitle' => 'Таймеры', 
            'timers' => $this->timerService->getTimersByIdUser( $this->userProvider->getId())
        ]);
    }

    public function create(GameService $gameService)
    {
        return view('pages.timer.add', [
            'games' => $gameService->getAll()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'game_id' => 'required|int'
        ]);

        if( !$this->userProvider->check() ) {
            return redirect()->route('dashboard.timer.index')->with('status', 'auth!');
        }

        $data = $request->only(['game_id', 'count_servers_in_game', 'name']);

        $this->timerService->create($data);

        return redirect()->route('dashboard.timer.index')->with('status', 'Timer added!');
    }

    public function edit(Timer $timer, UserService $userService, TimerEntityService $timerEntityService) {
        return view('pages.timer.edit', [
            'pageTitle' => 'Настройка таймера ' . $timer->name, 
            'timer' => $timer, 
            'users' => $userService->getUsersByTimer($timer), 
            'bosses' => $timerEntityService->getSettingBosses($timer), 
            'invites' => $this->inviteService->getAllInvitesByTimer($timer->id)
        ]);
    }

    public function update(Timer $timer, Request $request) {
        $data = $request->only(['formType', 'count_servers_game', 'boss', 'deleteUsers']);
        $data['timerId'] = $timer->id;

        $this->timerService->update($data);

        return redirect()->route('dashboard.timer.show', ['id' => $timer->id])->with('status', 'timer updated!');
    }

    public function show($id, GameService $gameService, TimerEntityService $timerEntityService) {
        $timerInfo = $this->timerService->getTimer($id);
        $game = $gameService->getById($timerInfo->game_id);
        $timerInfo->preview = $game->image;

        return view('pages.timer.show', [
            'pageTitle' => 'Таймер ' . $timerInfo->name, 
            'timerInfo' => $timerInfo, 
            'game' => $game, 
            'timerEntities' => $timerEntityService->getTimerEntities($timerInfo->id, $this->timerHistoryService)
        ]);
    }


    public function invite(Request $request) {
        $formData = $request->only(['email', 'timerId']);

        try {
            $newInvite = $this->inviteService->create($formData);

            return response()->json(['status' => "ok", "message" => "Инвайт отправили.", "data" => $newInvite]);
        } catch (\Throwable $th) {
            return response()->json(['status' => "danger", "message" => "Инвайт уже создан для данного Email"]);
        }
    }

    public function inviteAdd(Request $request)
    {
        $formData = $request->only(['invite-code']);
        $status = [];

        if( $this->userProvider->check() && $formData["invite-code"] ) {
            $status = $this->inviteService->add($formData);
        }

        return redirect()->route('dashboard.timer.index')->with($status);
    }

    public function addTimerItem(Request $request) {
        $formData = $request->only(['timerId', 'bossId', 'indexServer']);

        if($formData['timerId'] && $formData['bossId']) {
            $timerItemResult = $this->timerItemService->add($formData);
        }

        return response()->json($timerItemResult);
    }

    public function clearTimerItem(Request $request)
    {
        $formData = $request->only(['timerId', 'bossId', 'indexServer']);

        if($formData["timerId"] && $formData["bossId"]) {
            $timerItemResult = $this->timerItemService->remove($formData);

            return response()->json($timerItemResult);
        }
    }

    public function rewriteTimerItem (Request $request)
    {
        $formData = $request->only(['timerId', 'bossId', 'indexServer', 'utcDateDead', 'utcDateResp']);

        if($formData['timerId'] && $formData['bossId'] && (isset($formData['utcDateDead']) || isset($formData['utcDateResp']))) {
            $timerItemResult = $this->timerItemService->edit($formData);

            return response()->json($timerItemResult);
        }
    }

}
