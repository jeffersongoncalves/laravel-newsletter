<?php

use Illuminate\Console\Scheduling\Schedule;
use JeffersonGoncalves\Newsletter\NewsletterServiceProvider;

it('schedules the hourly send without building the scheduler while booting', function () {
    // The base TestCase turns the schedule off, so boot the provider again with it on.
    config(['newsletter.schedule_enabled' => true]);
    (new NewsletterServiceProvider(app()))->packageBooted();

    expect(app()->resolved(Schedule::class))->toBeFalse();

    $event = collect(app(Schedule::class)->events())->first(
        fn ($event) => str_contains($event->command ?? '', 'newsletter:send-scheduled')
    );

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe('0 * * * *');
});

it('does not schedule the send when disabled', function () {
    expect(app(Schedule::class)->events())->toBeEmpty();
});
