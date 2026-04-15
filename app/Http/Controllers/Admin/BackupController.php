<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * متحكم إدارة النسخ الاحتياطي (Database Backup) - BackupController
 * 
 * يختص بأخذ نسخة احتياطية من قاعدة بيانات المدرسة (تصميم الجداول والبيانات) 
 * بصيغة SQL وتخزينها، بالإضافة لإمكانية تحميلها أو حذفها لتوفير المساحة.
 */
class BackupController extends Controller
{
    /**
     * استعراض قائمة النسخ الاحتياطية المتوفرة على السيرفر (داخل مجلد storage/app/backups).
     */
    public function index()
    {
        $backups = [];
        $backupPath = storage_path('app/backups');
        
        if (is_dir($backupPath)) {
            $files = scandir($backupPath);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $backups[] = [
                        'filename' => $file,
                        'size' => filesize($backupPath . '/' . $file),
                        'date' => filemtime($backupPath . '/' . $file),
                    ];
                }
            }
            usort($backups, fn($a, $b) => $b['date'] - $a['date']);
        }

        return view('admin.backup.index', compact('backups'));
    }

    /**
     * إنشاء نسخة احتياطية جديدة لقاعدة البيانات عبر استخراج الهيكلية (Schema) والبيانات (Data)
     * وحفظها في ملف .sql جديد.
     */
    public function create()
    {
        $backupPath = storage_path('app/backups');
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $filepath = $backupPath . '/' . $filename;

        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $dbName;

        $sql = "-- Backup created: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$key;
            $createResult = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createResult[0]->{'Create Table'} . ";\n\n";

            $rows = DB::select("SELECT * FROM `{$tableName}`");
            foreach ($rows as $row) {
                $values = array_map(function ($val) {
                    return $val === null ? 'NULL' : "'" . addslashes($val) . "'";
                }, (array) $row);
                $sql .= "INSERT INTO `{$tableName}` VALUES(" . implode(',', $values) . ");\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($filepath, $sql);

        return back()->with('success', __('Create Backup') . ' - ' . $filename);
    }

    /**
     * تحميل ملف النسخة الاحتياطية كملف مفرد (SQL file).
     */
    public function download($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        if (!file_exists($filepath)) {
            return back()->with('error', 'File not found');
        }
        return response()->download($filepath);
    }

    /**
     * حذف ملف النسخة الاحتياطية نهائياً من القرص.
     */
    public function destroy($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        return back()->with('success', __('Deleted successfully'));
    }
}
