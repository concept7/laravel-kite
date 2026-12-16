<?php

use Concept7\LaravelKite\Jobs\ReportJob;
use Illuminate\Support\Facades\Bus;

test('command fails when credentials are missing', function () {
    config()->set('kite.token', '');

    $this->artisan('kite:report')
        ->expectsOutputToContain('Project credentials are missing!')
        ->assertExitCode(1);
});

test('command fails silently when credentials are missing and quiet', function () {
    config()->set('kite.token', '');

    $this->artisan('kite:report --quiet')
        ->assertExitCode(1);
});

test('command runs the report right away instead of queueing it', function () {
    config()->set('kite.token', 'token');
    Bus::fake();

    $this->artisan('kite:report')
        ->expectsOutputToContain('Report sent.')
        ->assertExitCode(0);

    Bus::assertDispatchedSync(ReportJob::class);
});
