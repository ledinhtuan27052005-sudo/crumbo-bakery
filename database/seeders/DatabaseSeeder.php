<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Nạp dữ liệu mẫu tiếng Việt đầy đủ cho 15 bảng từ file SQL chuẩn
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
        if ($sqlPath) {
            $sql = file_get_contents($sqlPath);
            // Chỉ thực thi phần INSERT dữ liệu mẫu từ sau dòng SET FOREIGN_KEY_CHECKS = 1;
            $parts = explode('SET FOREIGN_KEY_CHECKS = 1;', $sql);
            if (isset($parts[1])) {
                DB::unprepared($parts[1]);
            }
        }
    }
}
