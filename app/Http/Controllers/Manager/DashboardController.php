<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Game;
use App\Models\TimerEntity;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory; 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        
        return view('manager.dashboard');
    }

    public function importAdd() {
        return view('manager.bosses.import');
    }

    /**
     * Обновляем данные боссов
     * на основе файла xlsx
     */
    public function importStore(Request $request) {
        // $request->validate([
        //     'file' => 'required|file|max:10240',
        // ]);
        
        // Получение файла
        $file = $request->file('file');
        
        // Сохранение файла
        // $path = $file->store('uploads'); // Сохраняет в storage/app/uploads
        // $fullPath = storage_path('app/' . $path);
        $tempPath = $file->getRealPath();

        $inputFileType = 'Xlsx';

        $reader = IOFactory::createReader($inputFileType);
        $spreadsheet = $reader->load($tempPath);
        $worksheet = $spreadsheet->getActiveSheet();

        $dataArray = $worksheet->toArray();

        $gameId = 0;
        if(isset($dataArray[0][1]) && $dataArray[0][1]) {
            $gameId = $dataArray[1][1];
        }

        if($gameId) {
            // Если игры нет 404
            Game::findOrFail($gameId);

            $bosses = TimerEntity::where('game_id', $gameId)->get();

            foreach ($dataArray as $indexRow => $row) {
                $isBossInSite = false;
                if($indexRow > 0) {
                    $bossId = $row[0];
                    $bossType = $row[2];
                    $bossName = $row[3];
                    $bossLocation = $row[4];
                    $bossRespawn = $row[5];
                    $bossRespawnText = $row[6] ?? "";
                    $bossImagePath = $row[7];

                    if ($bossName) {

                        foreach($bosses as $bossInSite) {
                            if($bossInSite->name == $bossName) {
                                $isBossInSite = true;
                                $bossId = $bossInSite->id;
                                break;
                            }
                        }

                        if( !$isBossInSite ) {
                            TimerEntity::create([
                                "game_id" => $gameId,
                                "type" => $bossType,
                                "name" => $bossName,
                                "location" => $bossLocation,
                                // "respawn" => Carbon::createFromFormat('H:i:s', $bossRespawn)->toTimeString(),
                                "respawn" => $bossRespawn,
                                "respawn_text" => $bossRespawnText,
                                "image" => $bossImagePath
                            ]);
                        } else {
                            TimerEntity::find($bossId)->update([
                                "type" => $bossType,
                                "name" => $bossName,
                                "location" => $bossLocation,
                                // "respawn" => Carbon::createFromFormat('H:i:s', $bossRespawn)->toTimeString(),
                                "respawn" => $bossRespawn,
                                "respawn_text" => $bossRespawnText,
                                "image" => $bossImagePath
                            ]);
                        }
                    }
                }
            }
        }
        
        return back()->with('success', 'Файл успешно загружен!');
    }


    function getDownload() {
        $games = Game::get();
        return view('manager.bosses.getDownload', ['games'=> $games]);
    }

    function downloadFile(Request $request) {

        $gameId = $request->game;
        if($gameId) {
            $bosses = TimerEntity::where("game_id", $gameId)->get();

            // dd($gameId, $bosses);

            // Создаем новый Spreadsheet объект
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Заголовки столбцов
            $sheet->setCellValue('A1', 'ID');
            $sheet->setCellValue('B1', 'Game id');
            $sheet->setCellValue('C1', 'Type');
            $sheet->setCellValue('D1', 'Name');
            $sheet->setCellValue('E1', 'location');
            $sheet->setCellValue('F1', 'respawn');
            $sheet->setCellValue('G1', 'respawn text');
            $sheet->setCellValue('H1', 'image');

            // Заполняем данными
            $row = 2;
            foreach ($bosses as $boss) {
                $sheet->setCellValue('A' . $row, $boss->id);
                $sheet->setCellValue('B' . $row, $boss->game_id);
                $sheet->setCellValue('C' . $row, $boss->type);
                $sheet->setCellValue('D' . $row, $boss->name);
                $sheet->setCellValue('E' . $row, $boss->location);
                $sheet->setCellValue('F' . $row, $boss->respawn);
                $sheet->setCellValue('G' . $row, $boss->respawn_text);
                $sheet->setCellValue('H' . $row, $boss->image);
                $row++;
            }

            // Создаем временный файл
            $writer = new Xlsx($spreadsheet);

            // Генерируем имя файла с текущей датой
            $fileName = 'gametimer_bosses_' . $gameId . '_' . date('Y-m-d') . '.xlsx';

            // Возвращаем файл для скачивания
            return new StreamedResponse(
                function () use ($writer) {
                    $writer->save('php://output');
                },
                200,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                ]
            );
        }
    }
    
}
