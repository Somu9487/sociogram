<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use DB;

class CheckDB extends Command
{
    protected $signature = 'db:check';
    protected $description = 'Check database connection';

    public function handle()
    {
        try {
            $count = User::count();
            $this->info("✅ Database connected! Users count: " . $count);
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }
}
