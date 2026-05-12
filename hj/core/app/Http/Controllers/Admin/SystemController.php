<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use App\Lib\CurlRequest;
use App\Lib\FileManager;
use App\Models\UpdateLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function systemInfo(){
        $laravelVersion = app()->version();
        $timeZone = config('app.timezone');
        $pageTitle = 'Application Information';
        return view('admin.system.info',compact('pageTitle', 'laravelVersion','timeZone'));
    }

    public function optimize(){
        $pageTitle = 'Clear System Cache';
        return view('admin.system.optimize',compact('pageTitle'));
    }

    public function optimizeClear(){
        Artisan::call('optimize:clear');
        $notify[] = ['success','Cache cleared successfully'];
        return back()->withNotify($notify);
    }

    public function systemServerInfo(){
        $currentPHP = phpversion();
        $pageTitle = 'Server Information';
        $serverDetails = $_SERVER;
        return view('admin.system.server',compact('pageTitle', 'currentPHP', 'serverDetails'));
    }

    public function systemUpdate() {
        $pageTitle = 'System Updates';
        $updates = UpdateLog::orderBy('id','desc')->get();
        
        $location = storage_path('app/backups');
        $backups = [];
        if (\Illuminate\Support\Facades\File::exists($location)) {
            $backups = \Illuminate\Support\Facades\File::allFiles($location);
            usort($backups, function($a, $b) {
                return $b->getMTime() - $a->getMTime();
            });
        }

        return view('admin.system.update',compact('pageTitle', 'updates', 'backups'));
    }


    public function systemUpdateProcess(){
        if (gs('system_customized')) {
            return response()->json([
                'status'=>'error',
                'message'=>[
                    'The system already customized. You can\'t update the project'
                ]
            ]);
        }


        if (version_compare(systemDetails()['version'],gs('available_version'),'==')) {
            return response()->json([
                'status'=>'info',
                'message'=>[
                    'The system is currently up to date'
                ]
            ]);
        }


        if(!extension_loaded('zip')){
            return response()->json([
                'status'=>'error',
                'message'=>[
                    'Zip Extension is required to update the system'
                ]
            ]);
        }

        $purchasecode = env('PURCHASECODE');
        /*
        if (!$purchasecode) {
            return response()->json([
                'status'=>'error',
                'message'=>[
                    'Invalid request. Please contact with support'
                ]
            ]);
        }
        */

        $website = @$_SERVER['HTTP_HOST'] . @$_SERVER['REQUEST_URI'] . ' - ' . env("APP_URL");

        $response = CurlRequest::curlPostContent(VugiChugi::upman(),[
            'purchasecode'=>$purchasecode,
            'product'=>systemDetails()['name'],
            'version'=>systemDetails()['version'],
            'website'=>$website,
        ]);

        $response = json_decode($response);
        if($response->status == 'error'){
            return response()->json([
                'status'=>'error',
                'message'=>$response->message->error
            ]);
        }

        if($response->remark == 'already_updated'){
            return response()->json([
                'status'=>'info',
                'message'=>$response->message->success
            ]);
        }

        $directory = 'core/temp/';
        $files = [];
        foreach($response->data->files as $key => $fileUrl){

            $opts = [
                "http" => [
                    "method" => "GET",
                    "header" => "Purchase-Code: $purchasecode"
                ]
            ];

            $context = stream_context_create($opts);
            $fileContent = file_get_contents($fileUrl,false,$context);

            if(@json_decode($fileContent)->status == 'error'){
                return response()->json([
                    'status'=>'error',
                    'message'=>@json_decode($fileContent)->message->error
                ]);
            }
            file_put_contents($directory.$key.'.zip',$fileContent);
            $files[$key] = $fileContent;
        }

        $fileNames = array_keys($files);
        foreach($fileNames as $fileName){
            $rand    = Str::random(10);
            $dir     = base_path('temp/' . $rand);
            $extract = $this->extractZip(base_path('temp/' . $fileName.'.zip'), $dir);

            if ($extract == false) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while extracting the update']
                ]);
            }

            if (!file_exists($dir . '/config.json')) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Config file not found']
                ]);
            }

            $getConfig = file_get_contents($dir . '/config.json');
            $config    = json_decode($getConfig);

            $this->removeFile($directory . '/' . $fileName.'.zip');

            $mainFile = $dir . '/update.zip';
            if (!file_exists($mainFile)) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while patching the update']
                ]);
            }


            //move file
            $extract = $this->extractZip(base_path('temp/' . $rand . '/update.zip'), base_path('../'));
            if ($extract == false) {
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while extracting the update']
                ]);
            }



            //Execute database
            if (file_exists($dir . '/update.sql')) {
                $sql = file_get_contents($dir . '/update.sql');
                DB::unprepared($sql);
            }

            $updateLog = new UpdateLog();
            $updateLog->version = $config->version;
            $updateLog->update_log = $config->changes;
            $updateLog->save();

            $this->removeDir($dir);

        }
        Artisan::call('optimize:clear');
        return response()->json([
            'status'=>'success',
            'message'=>['System updated successfully']
        ]);
    }

    public function customUpdate(Request $request)
    {
        ini_set('max_execution_time', 600);
        ini_set('memory_limit', '512M');

        $url      = "https://updates.crevito.com/InvestPro/update.zip";
        $tempZip  = base_path('temp/custom_update.zip');
        $tempDir  = base_path('temp/custom_update_extracted');
        $finalDir = base_path('../'); // Extract outside core

        // Automatic Backup before update
        try {
            $location = storage_path('app/backups');
            if (!File::exists($location)) {
                File::makeDirectory($location, 0755, true);
            }
            $backupFile = $location . '/pre-update-' . date('Y-m-d_H-i-s') . '.sql';
            $this->backupDatabase($backupFile);
        } catch (\Exception $e) {
            // Optional: You could log this, but we'll proceed with update
        }

        if (!extension_loaded('zip')) {
            $notify[] = ['error', 'Zip Extension is required'];
            return back()->withNotify($notify);
        }

        try {
            // Record current version before update
            $fromVersion = systemDetails()['version'];

            // Download update ZIP
            $fileContent = @file_get_contents($url);
            if (!$fileContent) {
                throw new \Exception("Failed to download update from Crevito. Check your server's internet access.");
            }

            if (!is_dir(base_path('temp'))) {
                mkdir(base_path('temp'), 0755, true);
            }
            file_put_contents($tempZip, $fileContent);

            // Open ZIP and extract to temp dir first to read update.json
            $zip = new \ZipArchive;
            if ($zip->open($tempZip) !== TRUE) {
                throw new \Exception("Failed to open the downloaded zip file.");
            }

            // Clean and create temp extraction dir
            if (is_dir($tempDir)) {
                $this->removeDir($tempDir);
            }
            mkdir($tempDir, 0755, true);
            $zip->extractTo($tempDir);
            $zip->close();

            // Read update.json from the ZIP for version & changelog info
            $toVersion = null;
            $changelog = [];
            $jsonPath  = $tempDir . '/update.json';

            if (file_exists($jsonPath)) {
                $meta      = json_decode(file_get_contents($jsonPath), true);
                $toVersion = $meta['version'] ?? null;
                $changelog = $meta['changes'] ?? $meta['changelog'] ?? [];
            }

            // Abort if already on the same version
            if ($toVersion && version_compare($toVersion, $fromVersion, '<=')) {
                $this->removeDir($tempDir);
                unlink($tempZip);
                $notify[] = ['info', 'System is already up to date (v' . $fromVersion . '). No update applied.'];
                return back()->withNotify($notify);
            }

            // Now copy all extracted files to the final destination
            $this->copyDir($tempDir, $finalDir);


            // If update.json has a version, update it in helpers.php immediately
            if ($toVersion) {
                $helpersFile = base_path('app/Http/Helpers/helpers.php');
                if (file_exists($helpersFile)) {
                    $helpersContent = file_get_contents($helpersFile);
                    $helpersContent = preg_replace(
                        "/(\\\$system\['version'\]\s*=\s*')[^']*(')/",
                        "\${1}" . $toVersion . "\${2}",
                        $helpersContent
                    );
                    file_put_contents($helpersFile, $helpersContent);
                }
            }

            // Cleanup temp files
            $this->removeDir($tempDir);
            unlink($tempZip);

            // Save update log
            UpdateLog::create([
                'from_version' => $fromVersion,
                'version'      => $toVersion ?? 'Unknown',
                'update_log'   => $changelog ?: ['Updated from Crevito'],
            ]);

            Artisan::call('optimize:clear');

            $notify[] = ['success', 'System updated successfully from v' . $fromVersion . ($toVersion ? ' to v' . $toVersion : '')];

        } catch (\Exception $e) {
            if (file_exists($tempZip))  unlink($tempZip);
            if (is_dir($tempDir))       $this->removeDir($tempDir);
            $notify[] = ['error', $e->getMessage()];
        }

        return back()->withNotify($notify);
    }

    protected function copyDir(string $src, string $dst): void
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($src, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $target = $dst . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
            if ($item->isDir()) {
                if (!is_dir($target)) mkdir($target, 0755, true);
            } else {
                copy($item->getPathname(), $target);
            }
        }
    }


    public function systemUpdateLog(){
        $pageTitle = 'System Update Log';
        $updates = UpdateLog::orderBy('id','desc')->paginate(getPaginate());
        return view('admin.system.update_log',compact('pageTitle','updates'));
    }

    protected function extractZip($file, $extractTo)
    {
        $zip = new \ZipArchive;
        $res = $zip->open($file);
        if ($res != true) {
            return false;
        }

        for( $i = 0 ; $i < $zip->numFiles ; $i++ ) {
            if ( $zip->getNameIndex( $i ) != '/' && $zip->getNameIndex( $i ) != '__MACOSX/_' ) {
                $zip->extractTo( $extractTo, array($zip->getNameIndex($i)) );
            }
        }

        $zip->close();
        return true;
    }

    protected function removeFile($path)
    {
        $fileManager = new FileManager();
        $fileManager->removeFile($path);
    }

    protected function removeDir($location)
    {
        $fileManager = new FileManager();
        $fileManager->removeDirectory($location);
    }

    protected function backupDatabase($path)
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $columnName = 'Tables_in_' . $dbName;

        $sqlScript = "-- Database Backup\n";
        $sqlScript .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$columnName;

            // Handle table structure
            $createTable = DB::select("SHOW CREATE TABLE $tableName")[0];
            $sqlScript .= "\n\n" . $createTable->{'Create Table'} . ";\n\n";

            // Handle table data
            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $sqlScript .= "INSERT INTO $tableName VALUES (";
                $values = [];
                foreach ($row as $value) {
                    if (is_null($value)) {
                        $values[] = "NULL";
                    } else {
                        $values[] = "'" . addslashes($value) . "'";
                    }
                }
                $sqlScript .= implode(',', $values) . ");\n";
            }
        }

        File::put($path, $sqlScript);
    }
}
