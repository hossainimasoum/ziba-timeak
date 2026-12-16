<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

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
