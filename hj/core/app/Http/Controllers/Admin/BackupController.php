<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        $pageTitle = 'System Backups';
        
        // Soft Migration: ensure columns exist
        if (!\Illuminate\Support\Facades\Schema::hasColumn('general_settings', 'backup_schedule')) {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE general_settings ADD COLUMN backup_schedule VARCHAR(20) DEFAULT 'none'");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE general_settings ADD COLUMN backup_time VARCHAR(10) DEFAULT '00:00'");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE general_settings ADD COLUMN last_backup DATETIME DEFAULT NULL");
        }

        $location = storage_path('app/backups');
        if (!File::exists($location)) {
            File::makeDirectory($location, 0755, true);
        }
        $backups = File::allFiles($location);
        
        // Sort by modified time descending
        usort($backups, function($a, $b) {
            return $b->getMTime() - $a->getMTime();
        });

        return view('admin.system.backup', compact('pageTitle', 'backups'));
    }

    public function generate()
    {
        $filename = "backup-" . Carbon::now()->format('Y-m-d_H-i-s') . ".sql";
        $path = storage_path('app/backups/' . $filename);

        try {
            $this->backupDatabase($path);
            $notify[] = ['success', 'Database backup generated successfully'];
        } catch (\Exception $e) {
            $notify[] = ['error', 'Backup failed: ' . $e->getMessage()];
        }
        
        return back()->withNotify($notify);
    }

    public function download($file)
    {
        $path = storage_path('app/backups/' . $file);
        if (File::exists($path)) {
            return response()->download($path);
        }
        $notify[] = ['error', 'File not found'];
        return back()->withNotify($notify);
    }

    public function delete($file)
    {
        $path = storage_path('app/backups/' . $file);
        if (File::exists($path)) {
            File::delete($path);
            $notify[] = ['success', 'Backup deleted successfully'];
            return back()->withNotify($notify);
        }
        $notify[] = ['error', 'File not found'];
        return back()->withNotify($notify);
    }

    public function setting(Request $request)
    {
        $general = gs();
        $general->backup_schedule = $request->backup_schedule;
        $general->backup_time = $request->backup_time;
        $general->save();

        $notify[] = ['success', 'Backup schedule and time updated successfully'];
        return back()->withNotify($notify);
    }

    protected function backupDatabase($path)
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $columnName = 'Tables_in_' . $dbName;

        $sqlScript = "-- Database Backup\n";
        $sqlScript .= "-- Date: " . now() . "\n\n";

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

    // This can be triggered by a Cron Job
    public function cronBackup()
    {
        $general = gs();
        $schedule = $general->backup_schedule;
        $backupTime = $general->backup_time ?? '00:00'; 

        if ($schedule == 'none') {
            echo "Backup schedule is disabled.";
            return;
        }

        $now = Carbon::now();
        $timeParts = explode(':', $backupTime);
        $scheduledToday = Carbon::today()
            ->setHour((int)$timeParts[0])
            ->setMinute(isset($timeParts[1]) ? (int)$timeParts[1] : 0);
        $lastBackup = $general->last_backup ? Carbon::parse($general->last_backup) : null;

        $shouldBackup = false;

        // Trigger if we passed the scheduled time today and haven't backed up today
        if ($now->greaterThanOrEqualTo($scheduledToday)) {
            if (!$lastBackup || $lastBackup->lessThan($scheduledToday)) {
                
                if ($schedule == 'daily') {
                    $shouldBackup = true;
                } elseif ($schedule == 'weekly' && (!$lastBackup || $lastBackup->diffInDays($now) >= 7)) {
                    $shouldBackup = true;
                } elseif ($schedule == 'monthly' && (!$lastBackup || $lastBackup->diffInDays($now) >= 30)) {
                    $shouldBackup = true;
                }
            }
        }

        if ($shouldBackup) {
            $filename = "auto-backup-" . $now->format('Y-m-d_H-i-s') . ".sql";
            $path = storage_path('app/backups/' . $filename);
            
            try {
                $this->backupDatabase($path);
                $general->last_backup = $now;
                $general->save();
                echo "Backup generated: " . $filename;
            } catch (\Exception $e) {
                echo "Backup failed: " . $e->getMessage();
            }
        } else {
            echo "Not time for backup yet or already backed up for this cycle.";
        }
    }
}
