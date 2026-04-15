<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * أمر لوحدة التحكم (Console Command) - إعداد النظام المبدئي
 * يستخدم لإعداد النظام المدرسي لأول مرة أو إعادة ضبطه.
 * يشمل ترحيل قواعد البيانات (Migrations)، زرع البيانات (Seeding)، ومسح التخزين المؤقت (Caches).
 */
class SchoolSetup extends Command
{
    protected $signature = 'school:setup {--fresh : Drop all tables and re-run migrations} {--seed : Seed the database with demo data}';
    
    protected $description = 'Setup the school system (migrate, seed, cache)';

    public function handle(): int
    {
        $this->info('🏫 Setting up School Management System...');
        $this->newLine();

        // Step 1: Run migrations
        if ($this->option('fresh')) {
            $this->warn('Dropping all tables and re-running migrations...');
            $this->call('migrate:fresh');
        } else {
            $this->info('Running migrations...');
            $this->call('migrate');
        }
        $this->info('✅ Migrations complete');

        // Step 2: Seed if requested
        if ($this->option('seed')) {
            $this->info('Seeding database...');
            $this->call('db:seed');
            $this->info('✅ Database seeded');
        }

        // Step 3: Clear caches
        $this->info('Clearing caches...');
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('view:clear');
        $this->call('route:clear');
        $this->info('✅ Caches cleared');

        // Step 4: Create storage link
        if (!file_exists(public_path('storage'))) {
            $this->call('storage:link');
            $this->info('✅ Storage link created');
        }

        $this->newLine();
        $this->info('🎉 School system setup complete!');
        $this->info('Default admin: admin@admin.com / password');

        return Command::SUCCESS;
    }
}
