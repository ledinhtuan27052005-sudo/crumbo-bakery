<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Nạp dữ liệu mẫu tiếng Việt đầy đủ cho 18 bảng từ file SQL chuẩn.
     */
    public function run(): void
    {
        $candidates = [
            database_path('sql/food_ordering.sql'),
            base_path('../database/food_ordering.sql'),
        ];

        $sqlPath = null;
        foreach ($candidates as $path) {
            if (file_exists($path)) {
                $sqlPath = $path;
                break;
            }
        }

        if (!$sqlPath) {
            return;
        }

        $sql = file_get_contents($sqlPath);
        if ($sql === false) {
            return;
        }

        // Trích xuất toàn bộ câu lệnh INSERT INTO ...); (hỗ trợ cả bản mysqldump nhiều dòng lẫn 1 dòng)
        preg_match_all('/^INSERT\s+INTO\s+`([^`]+)`[\s\S]*?\);\s*$/m', $sql, $matches, PREG_SET_ORDER);

        if (empty($matches)) {
            return;
        }

        $skipTables = ['migrations', 'personal_access_tokens'];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            foreach ($matches as $m) {
                $table = $m[1];
                if (in_array($table, $skipTables, true)) {
                    continue;
                }
                if (DB::table($table)->count() > 0) {
                    continue;
                }
                DB::unprepared($m[0]);
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
