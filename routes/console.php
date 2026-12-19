<?php

use App\Models\User;
use App\Services\WaitlistService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('nobatino:expire-waitlist', function () {
    $count = WaitlistService::expireOffers();
    $this->info("Expired {$count} waitlist offer(s) and advanced queues.");
})->purpose('Expire elapsed waitlist slot offers and promote the next waiting customer');

Schedule::command('nobatino:expire-waitlist')->everyFiveMinutes();

Artisan::command('zibatime:make-owner {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("No user found with email: {$email}");
        return 1;
    }

    $user->update([
        'role' => User::ROLE_PLATFORM_OWNER,
        'is_active' => true,
    ]);

    $this->info("User {$user->name} ({$user->email}) is now Platform Owner.");
    return 0;
})->purpose('Promote an existing user to protected Platform Owner (Super Admin)');
