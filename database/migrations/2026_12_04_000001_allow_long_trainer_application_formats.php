<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `teacher_form` MODIFY COLUMN `format` TEXT NULL');
    }

    public function down(): void
    {
        if (DB::table('teacher_form')->whereRaw('CHAR_LENGTH(`format`) > 255')->exists()) {
            throw new \RuntimeException('Cannot shorten the training format column while it contains longer submissions.');
        }

        DB::statement('ALTER TABLE `teacher_form` MODIFY COLUMN `format` VARCHAR(255) NULL');
    }
};
