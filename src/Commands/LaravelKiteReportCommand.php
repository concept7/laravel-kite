<?php

namespace Concept7\LaravelKite\Commands;

use Concept7\Kite\KiteConfig;
use Concept7\LaravelKite\Jobs\ReportJob;
use Illuminate\Console\Command;
use Throwable;

class LaravelKiteReportCommand extends Command
{
    public $signature = 'kite:report';

    public $description = 'Report project data to Kite.';

    public function handle(): int
    {
        $config = new KiteConfig(
            token: config('kite.token'),
            uri: config('kite.uri'),
        );

        if (! $config->isValid()) {
            $this->error('Project credentials are missing!');

            return self::FAILURE;
        }

        try {
            dispatch_sync(new ReportJob);
        } catch (Throwable $exception) {
            report($exception);

            $this->warn('Report failed: '.$exception->getMessage());

            return self::SUCCESS;
        }

        $this->info('Report sent.');

        return self::SUCCESS;
    }
}
