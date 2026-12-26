<?php

namespace Tests\Concerns;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

trait MigratesTestDatabase
{
    protected function setUpTraits()
    {
        $exitCode = Artisan::call('migrate', [
            '--database' => 'sqlite',
            '--force' => true,
        ]);

        if ($exitCode !== Command::SUCCESS) {
            throw new RuntimeException(Artisan::output());
        }

        return parent::setUpTraits();
    }
}
