<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('db:truncate {table : The table name to truncate}', function ($table) {
    if (! $table) {
        $this->error('Table name is required.');

        return 1;
    }

    try {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
            DB::statement("DELETE FROM {$table}");
            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::statement("TRUNCATE TABLE {$table}");
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $this->info("Table '{$table}' truncated successfully.");

        return 0;
    } catch (Throwable $e) {
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        DB::statement('PRAGMA foreign_keys = ON');
        $this->error('Failed to truncate table: '.$e->getMessage());

        return 1;
    }
})->purpose('Truncate a table with foreign key checks disabled');
