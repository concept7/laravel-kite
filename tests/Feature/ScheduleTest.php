<?php

use Illuminate\Console\Scheduling\Schedule;

test('kite:check-advisories is scheduled every thirty minutes but kite:report is not scheduled at all', function () {
    $events = app(Schedule::class)->events();

    $commands = collect($events)->map(fn ($event) => $event->command);

    $checkAdvisories = collect($events)->first(fn ($event): bool => str_contains($event->command, 'kite:check-advisories'));

    expect($checkAdvisories?->expression)->toBe('*/30 * * * *')
        ->and($commands->contains(fn (string $command): bool => str_contains($command, 'kite:report')))->toBeFalse();
});
