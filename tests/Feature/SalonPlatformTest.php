<?php

namespace Tests\Feature;

use App\Mail\FailedLoginAlertMail;
use App\Mail\PasswordResetMail;
use App\Mail\StaffAdminCreatedMail;
use App\Mail\WaitlistSlotOfferedMail;
use App\Mail\WelcomeVerifyMail;
use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\MobileStylist;
use App\Models\ProviderPhoto;
use App\Models\Report;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use App\Models\UserNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SalonPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_marketplace_loads_in_english_ltr_and_switches_to_persian_rtl(): void
    {
        $this->seed(DatabaseSeeder::class);

        $enResponse = $this->get('/');
        $enResponse->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Royal Blade Barbershop');

        $this->get('/locale/fa')->assertRedirect();

        $faResponse = $this->get('/');
        $faResponse->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('آرایشگاه مردانه رویال بلید');
    }

    public function test_marketplace_filters_approved_salons_and_mobile_stylists(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?type=salon&category=womens_salon')
            ->assertOk()
            ->assertSee('Negin Beauty Lounge')
            ->assertDontSee('Royal Blade Barbershop')
            ->assertDontSee('Aria Unisex Studio'); // pending salon hidden

        $this->get('/?type=mobile_stylist')
            ->assertOk()
            ->assertSee('Arman Mobile Barber')
            ->assertDontSee('Negin Beauty Lounge');
    }

    public function test_customer_can_book_submit_deposit_review_and_cancel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        // Clear seeded awaiting_confirmation bookings so customer starts unblocked
        Booking::where('customer_id', $customer->id)
            ->where('status', Booking::STATUS_AWAITING_CONFIRMATION)
            ->update(['status' => Booking::STATUS_CONFIRMED]);
        $salon = Salon::where('status', 'approved')->firstOrFail();
        $service = $salon->activeServices()->firstOrFail();

        $this->actingAs($customer);
        Storage::fake('local');

        // Booking with payment_method=sandbox redirects straight to Shaparak Payment Sandbox
        $this->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(4)->format('Y-m-d H:i'),
            'payment_method' => 'sandbox',
        ])->assertRedirect();

        $booking = Booking::latest('id')->firstOrFail();
        $this->assertSame(Booking::STATUS_PENDING_DEPOSIT, $booking->status);

        // Open Sandbox gateway page and approve test payment -> booking confirmed with SBX tracking code
        $this->get("/customer/payments/sandbox/{$booking->id}")
            ->assertOk()
            ->assertSee('SANDBOX');

        $this->post("/customer/payments/sandbox/{$booking->id}", [
            'action' => 'pay',
            'card_number' => '6037-9971-0000-1234',
            'cvv2' => '482',
            'exp_month' => '08',
            'exp_year' => '07',
            'otp_code' => '123456',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertStringStartsWith('SBX-', (string) $booking->deposit_reference);

        // Cancel booking
        $this->patch("/customer/bookings/{$booking->id}/cancel")->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);

        // Completed booking can be reviewed
        $completed = Booking::create([
            'booking_code' => 'BK-TEST-DONE',
            'customer_id' => $customer->id,
            'bookable_type' => Salon::class,
            'bookable_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->subDay(),
            'total_price' => $service->price,
            'deposit_amount' => $service->deposit_amount,
            'status' => Booking::STATUS_COMPLETED,
        ]);

        $this->post("/customer/bookings/{$completed->id}/review", [
            'rating' => 5,
            'comment' => 'Excellent service!',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $completed->id,
            'rating' => 5,
        ]);
    }

    public function test_salon_owner_can_manage_services_and_confirm_deposit(): void
    {
        $this->seed(DatabaseSeeder::class);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $salon = $owner->salon;
        $booking = $salon->bookings()->where('status', Booking::STATUS_AWAITING_CONFIRMATION)->firstOrFail();

        $this->actingAs($owner);
        $this->get('/salon/dashboard')->assertOk()->assertSee($salon->name_en);

        $this->post('/salon/services', [
            'name' => 'Keratin Mask',
            'description' => 'Deep repair keratin mask for healthy hair',
            'duration_minutes' => 30,
            'price' => 300000,
            'deposit_amount' => 50000,
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('services', [
            'name' => 'Keratin Mask',
            'description' => 'Deep repair keratin mask for healthy hair',
        ]);

        $this->patch("/salon/bookings/{$booking->id}/status", [
            'action' => 'confirm',
            'provider_note' => 'Deposit verified.',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_mobile_stylist_requires_address_and_can_update_coverage_and_requests(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        Booking::where('customer_id', $customer->id)
            ->where('status', Booking::STATUS_AWAITING_CONFIRMATION)
            ->update(['status' => Booking::STATUS_PENDING_DEPOSIT]);
        $stylist = MobileStylist::where('status', 'approved')->firstOrFail();
        $service = $stylist->activeServices()->firstOrFail();

        // Booking mobile stylist without address fails validation
        Storage::fake('local');
        $this->actingAs($customer)
            ->post('/customer/bookings', [
                'provider_type' => 'mobile_stylist',
                'provider_id' => $stylist->id,
                'service_id' => $service->id,
                'appointment_at' => now()->addDays(2)->format('Y-m-d H:i'),
                'deposit_receipt' => UploadedFile::fake()->image('receipt.jpg'),
            ])
            ->assertSessionHasErrors('customer_address');

        // Stylist updates coverage area and confirms request
        $stylistUser = $stylist->user;
        $this->actingAs($stylistUser)
            ->post('/stylist/profile', [
                'display_name_en' => $stylist->display_name_en,
                'display_name_fa' => $stylist->display_name_fa,
                'specialty' => $stylist->specialty,
                'city_en' => 'Tehran',
                'city_fa' => 'تهران',
                'coverage_areas_en' => 'Jordan, Vanak, Elahieh',
                'coverage_areas_fa' => 'جردن، ونک، الهیه',
                'max_radius_km' => 22,
                'travel_fee' => 180000,
                'phone' => $stylist->phone,
                'is_available' => '1',
            ])
            ->assertRedirect();

        $this->assertSame(22, $stylist->fresh()->max_radius_km);

        $requestBooking = $stylist->bookings()->firstOrFail();
        $this->patch("/stylist/bookings/{$requestBooking->id}/status", [
            'action' => 'confirm',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $requestBooking->fresh()->status);
    }

    public function test_admin_can_approve_salons_manage_users_and_resolve_reports(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $pendingSalon = Salon::where('status', 'pending')->firstOrFail();
        $report = Report::where('status', Report::STATUS_OPEN)->firstOrFail();
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        $this->actingAs($admin);
        $this->get('/admin/dashboard')->assertOk();

        // Approve pending salon
        $this->patch("/admin/salons/{$pendingSalon->id}/status", [
            'status' => 'approved',
            'admin_note' => 'Verified license.',
        ])->assertRedirect();
        $this->assertSame('approved', $pendingSalon->fresh()->status);

        // Suspend customer
        $this->patch("/admin/users/{$customer->id}", [
            'role' => User::ROLE_CUSTOMER,
        ])->assertRedirect();
        $this->assertFalse($customer->fresh()->is_active);

        // Resolve report
        $this->patch("/admin/reports/{$report->id}", [
            'status' => Report::STATUS_RESOLVED,
            'admin_resolution_note' => 'Hours verified with owner.',
        ])->assertRedirect();

        $this->assertSame(Report::STATUS_RESOLVED, $report->fresh()->status);
    }

    public function test_role_guard_blocks_unauthorized_panel_access(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/salon/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/stylist/dashboard')->assertForbidden();
    }

    public function test_registration_sends_welcome_verification_email_and_verifies_signed_link(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'New Client',
            'email' => 'newclient@zibatime.test',
            'phone' => '+989120009988',
            'city' => 'Tehran',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'Secret#1234',
            'password_confirmation' => 'Secret#1234',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'newclient@zibatime.test')->firstOrFail();
        $this->assertNull($user->email_verified_at);

        Mail::assertSent(WelcomeVerifyMail::class, fn ($mail) => $mail->hasTo('newclient@zibatime.test'));

        $verifyUrl = \App\Services\PlatformNotifier::buildVerificationUrl($user);

        // Invalid token shows clean Not-Approved status page instead of raw error
        $this->get("/email/verify/{$user->id}/invalidhash")
            ->assertOk()
            ->assertSee('Email Verification Link Invalid or Expired');

        // Valid verification link opens dedicated Email Approved & Verified page
        $this->get($verifyUrl)
            ->assertOk()
            ->assertSee('Email Approved & Verified');

        $this->assertNotNull($user->fresh()->email_verified_at);

        // Profile update & password reset form load
        $this->actingAs($user->fresh())->put('/profile', [
            'name' => 'Updated Client',
            'phone' => '+989120009999',
            'city' => 'Shiraz',
            'preferred_locale' => 'fa',
        ])->assertRedirect();

        $this->assertSame('Updated Client', $user->fresh()->name);

        // Registering as salon_owner automatically creates a starter pending Salon record
        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Golden Scissors Shop',
            'email' => 'goldenscissors@zibatime.test',
            'phone' => '+989123339999',
            'city' => 'Tehran',
            'role' => User::ROLE_SALON_OWNER,
            'password' => 'Secret#1234',
            'password_confirmation' => 'Secret#1234',
        ])->assertRedirect(route('verification.notice'));

        $owner = User::where('email', 'goldenscissors@zibatime.test')->firstOrFail();
        $this->actingAs($owner)->post('/verify-account/otp', ['otp' => $owner->otp_code])
            ->assertRedirect(route('salon.dashboard'));

        $this->assertDatabaseHas('salons', [
            'name_en' => 'Golden Scissors Shop',
            'status' => 'pending',
        ]);
    }

    public function test_smart_time_slot_picker_blocks_double_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        Booking::where('customer_id', $customer->id)
            ->where('status', Booking::STATUS_AWAITING_CONFIRMATION)
            ->update(['status' => Booking::STATUS_CONFIRMED]);
        $salon = Salon::where('status', 'approved')->firstOrFail();
        $service = $salon->activeServices()->firstOrFail();

        $targetDate = now()->addDays(5)->format('Y-m-d');
        $slotTime = "{$targetDate}T14:00";
        Storage::fake('local');

        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slotTime,
            'deposit_receipt' => UploadedFile::fake()->image('r1.jpg'),
        ])->assertRedirect(route('customer.bookings.index'));

        // Confirm first booking so customer isn't blocked by deposit review guard when testing double-booking
        Booking::where('customer_id', $customer->id)->latest('id')->first()->update(['status' => Booking::STATUS_CONFIRMED]);

        // Slot endpoint marks 14:00 unavailable
        $slotsResp = $this->getJson("/providers/salon/{$salon->id}/slots?date={$targetDate}&service_id={$service->id}");
        $slotsResp->assertOk();
        $slot14 = collect($slotsResp->json('slots'))->firstWhere('time', '14:00');
        $this->assertFalse($slot14['available']);

        // Attempting to double-book 14:00 fails validation
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slotTime,
            'deposit_receipt' => UploadedFile::fake()->image('r2.jpg'),
        ])->assertSessionHasErrors('appointment_at');
    }

    public function test_provider_can_upload_and_delete_portfolio_photos(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();

        $this->actingAs($owner)
            ->get('/salon/dashboard?tab=gallery')
            ->assertOk()
            ->assertSee('name="title"', false)
            ->assertSee('name="description"', false)
            ->assertDontSee('name="caption_en"', false)
            ->assertDontSee('name="caption_fa"', false)
            ->assertDontSee('data-persian-field', false);

        $this->actingAs($owner)->post('/salon/photos', [
            'photo' => UploadedFile::fake()->image('haircut.jpg', 600, 400),
            'title' => 'Classic Taper',
            'description' => 'Clean low taper fade with scissor trim on top',
        ])->assertRedirect();

        $photo = ProviderPhoto::firstOrFail();
        $this->assertSame('Classic Taper', $photo->caption_en);
        $this->assertSame('Classic Taper', $photo->caption_fa);
        $this->assertSame('Clean low taper fade with scissor trim on top', $photo->description);

        $this->actingAs($owner)
            ->get('/salon/dashboard?tab=gallery')
            ->assertOk()
            ->assertSee('Classic Taper')
            ->assertSee('Clean low taper fade with scissor trim on top');

        $this->get("/photos/{$photo->id}")->assertOk();

        $this->actingAs($owner)->delete("/salon/photos/{$photo->id}")->assertRedirect();
        $this->assertDatabaseCount('provider_photos', 0);
    }

    public function test_booking_chat_call_requests_webrtc_signaling_and_notifications(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $outsider = User::where('email', 'owner2@zibatime.test')->firstOrFail();
        $booking = Booking::where('booking_code', 'BK-20261215-2044')->firstOrFail();

        // Outsider blocked
        $this->actingAs($outsider)->get("/bookings/{$booking->id}/chat")->assertForbidden();

        // Customer sends chat message & callback request
        $this->actingAs($customer)->postJson("/bookings/{$booking->id}/messages", [
            'message_type' => 'text',
            'message' => 'Can we start 10 mins earlier?',
        ])->assertCreated();

        $this->actingAs($customer)->postJson("/bookings/{$booking->id}/messages", [
            'message_type' => 'call_request',
        ])->assertCreated();

        // Customer sends WebRTC ringing + offer signal to salon owner
        $this->actingAs($customer)->postJson("/bookings/{$booking->id}/call/signal", [
            'signal_type' => 'ringing',
        ])->assertCreated();

        // Owner polls signals and receives ringing signal once
        $poll = $this->actingAs($owner)->getJson("/bookings/{$booking->id}/call/signals");
        $poll->assertOk()->assertJsonCount(1, 'signals');
        $this->actingAs($owner)->getJson("/bookings/{$booking->id}/call/signals")->assertJsonCount(0, 'signals');

        // Owner polls header notifications and marks all read
        $notifPoll = $this->actingAs($owner)->getJson('/notifications/poll');
        $notifPoll->assertOk();
        $this->assertGreaterThanOrEqual(1, $notifPoll->json('unread_count'));

        $this->actingAs($owner)->postJson('/notifications/read-all')->assertOk();
        $this->assertSame(0, $this->actingAs($owner)->getJson('/notifications/poll')->json('unread_count'));
    }

    public function test_qa_hardening_filters_blackout_blocks_review_moderation_and_demo_guard(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        Booking::where('customer_id', $customer->id)
            ->where('status', Booking::STATUS_AWAITING_CONFIRMATION)
            ->update(['status' => Booking::STATUS_CONFIRMED]);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $salon = $owner->salon;
        $service = $salon->activeServices()->firstOrFail();
        $stylist = MobileStylist::where('status', 'approved')->firstOrFail();

        // 1. Marketplace rating & max_price filters
        $this->get('/?min_rating=4&max_price=1000000&sort=rating_desc')
            ->assertOk()
            ->assertSee('Royal Blade Barbershop')
            ->assertDontSee('Negin Beauty Lounge');

        // 2. Demo login disabled when app.demo_login_enabled is false
        config(['app.demo_login_enabled' => false]);
        $this->post('/login/demo/admin')->assertForbidden();

        // 3. Unavailable mobile stylist rejects new bookings
        Storage::fake('local');
        $stylist->update(['is_available' => false]);
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'mobile_stylist',
            'provider_id' => $stylist->id,
            'service_id' => $stylist->activeServices()->firstOrFail()->id,
            'appointment_at' => now()->addDays(4)->setTime(12, 0)->format('Y-m-d\TH:i'),
            'customer_address' => 'Tehran, Vanak Sq',
            'deposit_receipt' => UploadedFile::fake()->image('r1.jpg'),
        ])->assertSessionHasErrors('appointment_at');

        // 4. Provider blackout time block prevents booking
        $blockDate = now()->addDays(6)->format('Y-m-d');
        $this->actingAs($owner)->post('/salon/time-blocks', [
            'starts_at' => "{$blockDate}T13:00",
            'ends_at' => "{$blockDate}T15:00",
            'reason' => 'Staff training',
        ])->assertRedirect();

        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => "{$blockDate}T13:30",
            'deposit_receipt' => UploadedFile::fake()->image('r2.jpg'),
        ])->assertSessionHasErrors('appointment_at');

        // 5. Confirmed (not yet completed) booking cannot be reviewed
        $confirmedOnly = Booking::create([
            'booking_code' => 'BK-CONF-ONLY',
            'customer_id' => $customer->id,
            'bookable_type' => Salon::class,
            'bookable_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(7),
            'total_price' => $service->price,
            'deposit_amount' => $service->deposit_amount,
            'status' => Booking::STATUS_CONFIRMED,
        ]);
        $this->assertFalse($confirmedOnly->canBeReviewed());

        // 6. Admin toggles review visibility and views financial KPIs
        $review = \App\Models\Review::firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Verified Deposits Total');

        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle")->assertRedirect();
        $this->assertFalse($review->fresh()->is_visible);
    }

    public function test_failed_login_sends_security_alert_and_password_reset_uses_public_url(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('email', 'customer@zibatime.test')->firstOrFail();

        // 1. Failed login triggers security alert email + in-app notification
        $this->post('/login', [
            'email' => 'customer@zibatime.test',
            'password' => 'wrong-password-123',
        ])->assertSessionHasErrors('email');

        Mail::assertSent(FailedLoginAlertMail::class, fn ($mail) => $mail->hasTo('customer@zibatime.test'));
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $customer->id,
            'type' => 'security_failed_login',
        ]);

        // 2. Forgot password submitted from localhost still generates public APP_URL reset link
        config(['app.url' => 'https://selecting-amazing-spoken-carl.trycloudflare.com']);

        $this->post('http://127.0.0.1:8000/forgot-password', [
            'email' => 'customer@zibatime.test',
        ])->assertSessionHas('success');

        $capturedResetUrl = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use (&$capturedResetUrl) {
            $capturedResetUrl = $mail->resetUrl;
            return $mail->hasTo('customer@zibatime.test')
                && str_starts_with($mail->resetUrl, 'https://selecting-amazing-spoken-carl.trycloudflare.com/reset-password/');
        });

        // 3. Extract token and complete password reset EVEN while already logged in
        $path = parse_url((string) $capturedResetUrl, PHP_URL_PATH);
        $token = basename((string) $path);

        $this->actingAs($customer)
            ->get("/reset-password/{$token}?email=customer@zibatime.test")
            ->assertOk()
            ->assertSee('Set New Password');

        $this->actingAs($customer)->post('/reset-password', [
            'token' => $token,
            'email' => 'customer@zibatime.test',
            'password' => 'brandNewPass99',
            'password_confirmation' => 'brandNewPass99',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'customer@zibatime.test',
            'password' => 'brandNewPass99',
        ])->assertRedirect(route('profile.edit'));
    }

    public function test_platform_owner_can_create_staff_admins_and_is_protected_from_regular_admins(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $owner = User::where('role', User::ROLE_PLATFORM_OWNER)->firstOrFail();
        $staffAdmin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $booking = Booking::where('status', Booking::STATUS_AWAITING_CONFIRMATION)->firstOrFail();

        // 1. Platform Owner creates a new Staff Admin and onboarding email is dispatched
        $this->actingAs($owner)->post('/admin/staff', [
            'name' => 'Moderator Sara',
            'email' => 'mod-sara@zibatime.test',
            'phone' => '+989128880000',
            'city' => 'Tehran',
            'password' => 'modSecret88',
        ])->assertRedirect();

        $newAdmin = User::where('email', 'mod-sara@zibatime.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $newAdmin->role);
        Mail::assertSent(StaffAdminCreatedMail::class, fn ($m) => $m->hasTo('mod-sara@zibatime.test'));

        // 2. Regular Staff Admin CANNOT create another Admin, nor modify Platform Owner or other Admins
        $this->actingAs($staffAdmin)->post('/admin/staff', [
            'name' => 'Rogue Admin',
            'email' => 'rogue@zibatime.test',
            'phone' => '+989129990000',
            'city' => 'Tehran',
            'password' => 'roguePass88',
        ])->assertForbidden();

        $this->actingAs($staffAdmin)->patch("/admin/users/{$owner->id}", [
            'role' => User::ROLE_CUSTOMER,
        ])->assertForbidden();

        $this->actingAs($staffAdmin)->patch("/admin/users/{$newAdmin->id}", [
            'role' => User::ROLE_CUSTOMER,
        ])->assertForbidden();

        // 3. Even Platform Owner cannot demote a Platform Owner account
        $this->actingAs($owner)->patch("/admin/users/{$owner->id}", [
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();

        // 4. Platform Owner CAN suspend/demote a Staff Admin and manage global bookings
        $this->actingAs($owner)->patch("/admin/users/{$newAdmin->id}", [
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect();
        $this->assertFalse($newAdmin->fresh()->is_active);

        $this->actingAs($owner)->patch("/admin/bookings/{$booking->id}/status", [
            'action' => 'confirm',
        ])->assertRedirect();
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_landing_structure_mobile_hub_bookings_tabs_and_profile_editing(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->get('/locale/fa');

        // Landing page includes hero canvas, exact 1-2-3 section order, and completely omits 3-step section
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('heroCv', false)
            ->assertSeeInOrder([
                'آرایشگاه‌های برتر',
                'آرایشگاه داری؟',
                'آرایشگر به محل تو می‌آید',
            ])
            ->assertDontSee('رزرو در سه قدم');

        // Dedicated Services & Salons pages from index.html topbar
        $this->get('/services')->assertOk()->assertSee('خدمات');
        $this->get('/salons')->assertOk()->assertSee('آرایشگاه‌ها');

        // Mobile stylists hub renders
        $this->get('/mobile-stylists')
            ->assertOk()
            ->assertSee('آرمان آرایشگر سیار مردانه');

        // Login page renders split visual form
        $this->get('/login')
            ->assertOk()
            ->assertSee('نوبتت را خودت انتخاب کن،');

        // Customer bookings segmented tabs, Salons bottom tab, & no demo simulation UI
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $this->actingAs($customer)
            ->get('/customer/bookings')
            ->assertOk()
            ->assertSee('لیست انتظار')
            ->assertSee('آرایشگاه‌ها')
            ->assertDontSee('شبیه‌سازی لغو توسط مشتری دیگر')
            ->assertDontSee('تغییر نقش (دمو)');

        $this->actingAs($customer)
            ->get('/profile')
            ->assertOk()
            ->assertSee('اعتبار کیف پول')
            ->assertSee('ویرایش پروفایل')
            ->assertDontSee('تغییر نقش (دمو)');

        $this->actingAs($customer)
            ->put('/profile', [
                'name' => 'سارا احمدی جدید',
                'email' => 'sara.updated@zibatime.test',
                'phone' => '+989121112233',
                'city' => 'تهران',
                'preferred_locale' => 'fa',
            ])->assertRedirect();

        $this->assertSame('سارا احمدی جدید', $customer->fresh()->name);
        $this->assertSame('sara.updated@zibatime.test', $customer->fresh()->email);

        // Inactive salon owner is hidden from public marketplace
        $ownerUser = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $ownerUser->update(['is_active' => false]);
        $this->get('/salons')->assertOk()->assertDontSee('Royal Blade Barbershop');
        $ownerUser->update(['is_active' => true]);

        // Admin can permanently delete a customer user and a salon
        $admin = User::where('role', User::ROLE_PLATFORM_OWNER)->firstOrFail();
        $tempUser = User::create([
            'name' => 'Temp Delete Me',
            'email' => 'deleteme@zibatime.test',
            'phone' => '09120000001',
            'city' => 'Tehran',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'secret1234',
        ]);
        $this->actingAs($admin)->delete("/admin/users/{$tempUser->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $tempUser->id]);
    }

    public function test_nobatino_branding_logout_preserves_locale_and_registration_is_resilient(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Nobatino branding & logo render on home page
        $this->get('/')
            ->assertOk()
            ->assertSee('Nobatino')
            ->assertSee('nobatino-logo.svg');

        // 2. Switch to Persian, register a new account, and log out -> Persian stays active
        $this->get('/locale/fa')->assertRedirect();

        $this->post('/register', [
            'name' => 'مریم کریمی',
            'email' => 'maryam.nobatino@example.com',
            'phone' => '+989123334455',
            'city' => 'تهران',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'Secret#1234',
            'password_confirmation' => 'Secret#1234',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', ['email' => 'maryam.nobatino@example.com']);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertSame('fa', session('locale'));

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('نوبتینو');

        // 3. Logging into an account whose DB preferred_locale is 'en' keeps browser's chosen 'fa' and never snaps to English
        $enUser = User::where('email', 'customer@zibatime.test')->firstOrFail();
        $this->assertSame('en', $enUser->preferred_locale);

        $this->withCookie('nobatino_locale', 'fa')->post('/login', [
            'email' => 'customer@zibatime.test',
            'password' => 'password',
        ])->assertRedirect(route('profile.edit'));

        $this->assertSame('fa', session('locale'));
        $this->assertSame('fa', $enUser->fresh()->preferred_locale);

        // 4. Even after session expires/restarts, nobatino_locale=fa cookie preserves Persian until user clicks /locale/en
        $this->flushSession();
        $this->withCookie('nobatino_locale', 'fa')->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false);

        $this->get('/locale/en')->assertRedirect();
        $this->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);
    }

    public function test_task1_salon_categories_owner_update_and_filtering_in_en_and_fa(): void
    {
        $this->seed(DatabaseSeeder::class);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $salon = $owner->salon;

        // Owner updates category to unisex via dedicated profile save endpoint
        $this->actingAs($owner)->post('/salon/profile', [
            'name_en' => $salon->name_en,
            'name_fa' => $salon->name_fa,
            'category' => 'unisex',
            'city_en' => $salon->city_en,
            'city_fa' => $salon->city_fa,
            'address_en' => $salon->address_en,
            'address_fa' => $salon->address_fa,
            'phone' => $salon->phone,
            'opening_hours' => $salon->opening_hours,
        ])->assertRedirect();

        $this->assertSame('unisex', $salon->fresh()->category);

        // Filter in English
        $this->get('/salons?cat=women')
            ->assertOk()
            ->assertSee('Negin Beauty Lounge')
            ->assertDontSee('Royal Blade Barbershop');

        $this->get('/salons?cat=unisex')
            ->assertOk()
            ->assertSee('Royal Blade Barbershop')
            ->assertDontSee('Negin Beauty Lounge');

        // Filter combined with search in Persian
        $this->get('/locale/fa');
        $this->get('/salons?cat=women&q=' . urlencode('نگین'))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('سالن زیبایی نگین')
            ->assertDontSee('آرایشگاه مردانه رویال بلید');
    }

    public function test_task2_clean_listing_pages_without_home_hero_for_logged_in_customer(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        // /salons for logged-in customer shows navbar + panel nav + listings, NO homepage hero/canvas
        $this->actingAs($customer)
            ->get('/salons')
            ->assertOk()
            ->assertSee('id="pnav"', false)
            ->assertSee('data-page="panel"', false)
            ->assertDontSee('id="heroCv"', false)
            ->assertDontSee('class="hero"', false);

        // /mobile-stylists for logged-in customer shows navbar + panel nav + stylists, NO homepage hero/canvas
        $this->actingAs($customer)
            ->get('/mobile-stylists')
            ->assertOk()
            ->assertSee('id="pnav"', false)
            ->assertSee('data-page="panel"', false)
            ->assertDontSee('id="heroCv"', false)
            ->assertDontSee('class="hero"', false);

        // Homepage still has hero
        $this->actingAs($customer)
            ->get('/')
            ->assertOk()
            ->assertSee('id="heroCv"', false);
    }

    public function test_task3_logout_redirects_home_preserves_locale_and_flashes_message(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        $this->get('/locale/fa');
        $this->actingAs($customer);

        $response = $this->post('/logout');
        $response->assertRedirect(route('home'))
            ->assertSessionHas('success', __('app.logged_out', [], 'fa'));

        $this->assertGuest();
        $this->assertSame('fa', session('locale'));

        // Destination page renders dismissible toast, skips preloader, and shows guest login/register links
        $this->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('id="flash-toast-wrap"', false)
            ->assertSee('data-flash-toast', false)
            ->assertSee(__('app.logged_out', [], 'fa'))
            ->assertDontSee('id="pre"', false)
            ->assertSee('ورود')
            ->assertSee('ثبت‌نام');
    }

    public function test_task4_notification_view_button_marks_read_and_redirects_to_relevant_target(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $booking = Booking::where('customer_id', $customer->id)->firstOrFail();

        // 1. Booking notification links to booking anchor, not /profile
        $bookingNotif = UserNotification::create([
            'user_id' => $customer->id,
            'type' => 'booking_confirmed',
            'title_en' => 'Confirmed',
            'title_fa' => 'تأیید شد',
            'link' => route('customer.bookings.index') . '#booking-' . $booking->id,
        ]);

        $this->actingAs($customer)
            ->get("/notifications/{$bookingNotif->id}/open")
            ->assertRedirect(route('customer.bookings.index') . '#booking-' . $booking->id);
        $this->assertNotNull($bookingNotif->fresh()->read_at);

        // 2. Notification with stale /profile link falls back to bookings, never /profile
        $staleNotif = UserNotification::create([
            'user_id' => $customer->id,
            'type' => 'booking_status',
            'title_en' => 'Booking update',
            'title_fa' => 'به‌روزرسانی نوبت',
            'link' => '/profile',
        ]);

        $this->actingAs($customer)
            ->get("/notifications/{$staleNotif->id}/open")
            ->assertRedirect(route('customer.bookings.index'));

        // 3. Waitlist notification redirects to waitlist tab
        $waitNotif = UserNotification::create([
            'user_id' => $customer->id,
            'type' => 'waitlist_offer',
            'title_en' => 'Slot open',
            'title_fa' => 'نوبت آزاد شد',
            'link' => null,
        ]);

        $this->actingAs($customer)
            ->get("/notifications/{$waitNotif->id}/open")
            ->assertRedirect(route('customer.bookings.index', ['tab' => 'wl']));
    }

    public function test_task5_profile_pages_are_readonly_and_dedicated_edit_pages_save(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $stylistUser = User::where('email', 'stylist@zibatime.test')->firstOrFail();

        // Customer /profile is compact & read-only (no PUT form, no delete button, no redundant detail boxes); /profile/edit has full details + delete
        $this->actingAs($customer)
            ->get('/profile')
            ->assertOk()
            ->assertSee(route('profile.edit_form'))
            ->assertDontSee('Preferred Language')
            ->assertDontSee('name="preferred_locale"', false)
            ->assertDontSee('Delete My Profile');

        $this->actingAs($customer)
            ->get('/profile/edit')
            ->assertOk()
            ->assertSee('Preferred Language')
            ->assertSee('nb-upload', false)
            ->assertSee('name="preferred_locale"', false)
            ->assertSee('Delete My Profile');

        // Salon Owner /salon/dashboard is read-only in profile tab; /salon/profile/edit has single-language inputs
        $this->actingAs($owner)
            ->get('/salon/dashboard')
            ->assertOk()
            ->assertSee(route('salon.profile.edit'))
            ->assertDontSee('name="address"', false)
            ->assertDontSee('name="address_en"', false);

        $this->actingAs($owner)
            ->get('/salon/profile/edit')
            ->assertOk()
            ->assertSee('name="address"', false)
            ->assertDontSee('name="address_en"', false)
            ->assertDontSee('data-persian-field', false);

        // Mobile Stylist /stylist/dashboard is read-only in profile tab; /stylist/profile/edit has single-language inputs
        $this->actingAs($stylistUser)
            ->get('/stylist/dashboard')
            ->assertOk()
            ->assertSee(route('stylist.profile.edit'))
            ->assertDontSee('Upgrade to Stylist Pro anytime via the Nobatino Company sandbox gateway')
            ->assertDontSee('name="coverage_areas"', false)
            ->assertDontSee('name="coverage_areas_en"', false);

        $this->actingAs($stylistUser)
            ->get('/stylist/profile/edit')
            ->assertOk()
            ->assertSee('name="coverage_areas"', false)
            ->assertDontSee('name="coverage_areas_en"', false)
            ->assertDontSee('data-persian-field', false);
    }

    public function test_task6_single_name_and_description_for_salon_and_mobile_services(): void
    {
        $this->seed(DatabaseSeeder::class);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $stylistUser = User::where('email', 'stylist@zibatime.test')->firstOrFail();

        // Dashboard service form shows single name & description inputs (no dual name_en/name_fa)
        $this->actingAs($owner)
            ->get('/salon/dashboard')
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="description"', false)
            ->assertDontSee('name="name_en"', false)
            ->assertDontSee('name="name_fa"', false);

        // Create salon service in Persian only -> shown identically in EN and FA
        $this->actingAs($owner)->post('/salon/services', [
            'name' => 'کوتاهی مدرن VIP',
            'description' => 'شستشو و حالت‌دهی کامل',
            'duration_minutes' => 45,
            'price' => 420000,
            'deposit_amount' => 100000,
            'is_active' => '1',
        ])->assertRedirect();

        // Create mobile stylist service in English only
        $this->actingAs($stylistUser)->post('/stylist/services', [
            'name' => 'Bridal Express Styling',
            'description' => 'On-location hair styling package',
            'duration_minutes' => 60,
            'price' => 950000,
            'deposit_amount' => 200000,
            'is_active' => '1',
        ])->assertRedirect();

        // Both appear as entered in English locale
        $this->get('/locale/en');
        $this->get('/salons/' . $owner->salon->slug)
            ->assertOk()
            ->assertSee('کوتاهی مدرن VIP')
            ->assertSee('شستشو و حالت‌دهی کامل');

        // And in Persian locale
        $this->get('/locale/fa');
        $this->get('/stylists/' . $stylistUser->mobileStylist->slug)
            ->assertOk()
            ->assertSee('Bridal Express Styling')
            ->assertSee('On-location hair styling package');
    }

    public function test_task7_admin_panel_discoverable_only_for_admin_and_owner_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        $platformOwner = User::where('role', User::ROLE_PLATFORM_OWNER)->firstOrFail();
        $staffAdmin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $salonOwner = User::where('email', 'owner@zibatime.test')->firstOrFail();

        // Login redirects admin directly to /admin/dashboard
        $this->post('/login', [
            'email' => $staffAdmin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        // Platform owner & admin see Admin Panel link in navbar on homepage
        $this->actingAs($platformOwner)
            ->get('/')
            ->assertOk()
            ->assertSee(route('admin.dashboard'));

        $this->actingAs($staffAdmin)
            ->get('/')
            ->assertOk()
            ->assertSee(route('admin.dashboard'));

        // Customer & salon owner do NOT see Admin Panel link and get 403
        $this->actingAs($customer)
            ->get('/')
            ->assertOk()
            ->assertDontSee(route('admin.dashboard'));

        $this->actingAs($salonOwner)
            ->get('/')
            ->assertOk()
            ->assertDontSee(route('admin.dashboard'));

        $this->actingAs($salonOwner)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_task8_waitlist_join_notify_prevent_double_booking_expire_advance_confirm_and_leave(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $salon = Salon::where('status', 'approved')->firstOrFail();
        $service = $salon->activeServices()->firstOrFail();

        $c1 = User::create([
            'name' => 'First Booked Client',
            'email' => 'wait1@nobatino.test',
            'phone' => '+989120001111',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);
        $c1b = User::create([
            'name' => 'Second Booked Client',
            'email' => 'wait1b@nobatino.test',
            'phone' => '+989120001112',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);
        $c2 = User::create([
            'name' => 'Waitlist First',
            'email' => 'wait2@nobatino.test',
            'phone' => '+989120002222',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'fa',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);
        $c3 = User::create([
            'name' => 'Waitlist Second',
            'email' => 'wait3@nobatino.test',
            'phone' => '+989120003333',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);
        $c4 = User::create([
            'name' => 'Outsider Client',
            'email' => 'wait4@nobatino.test',
            'phone' => '+989120004444',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);

        $day = now()->addDays(6)->format('Y-m-d');
        $slot09 = "{$day}T09:00";
        $slot10 = "{$day}T10:00";

        // 1. C1 books 09:00 and C1b books 10:00 (with required advance payment receipt photos)
        $this->actingAs($c1)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot09,
            'deposit_receipt' => UploadedFile::fake()->image('c1.jpg'),
        ])->assertRedirect(route('customer.bookings.index'));

        $this->actingAs($c1b)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot10,
            'deposit_receipt' => UploadedFile::fake()->image('c1b.jpg'),
        ])->assertRedirect(route('customer.bookings.index'));

        $booking1 = Booking::where('customer_id', $c1->id)->latest('id')->firstOrFail();
        $booking1b = Booking::where('customer_id', $c1b->id)->latest('id')->firstOrFail();

        // 2. C2 and C3 join the waitlist for that day
        $this->actingAs($c2)->post('/customer/waitlist', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot09,
        ])->assertRedirect(route('customer.bookings.index', ['tab' => 'wl']));

        $this->actingAs($c3)->post('/customer/waitlist', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot10,
        ])->assertRedirect(route('customer.bookings.index', ['tab' => 'wl']));

        $entry2 = BookingWaitlist::where('customer_id', $c2->id)->firstOrFail();
        $entry3 = BookingWaitlist::where('customer_id', $c3->id)->firstOrFail();

        // 3. C1 cancels 09:00 -> C1b shifts down from 10:00 to 09:00, and freed end slot 10:00 is offered to C2 (5h hold)
        $this->actingAs($c1)->patch("/customer/bookings/{$booking1->id}/cancel")->assertRedirect();

        $this->assertSame("{$day} 09:00", $booking1b->fresh()->appointment_at->format('Y-m-d H:i'));
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $c1b->id,
            'type' => 'booking_shifted',
        ]);

        $entry2->refresh();
        $this->assertSame(BookingWaitlist::STATUS_OFFERED, $entry2->status);
        $this->assertSame("{$day} 10:00", $entry2->appointment_at->format('Y-m-d H:i'));
        $this->assertGreaterThanOrEqual(4, now()->diffInHours($entry2->offer_expires_at));
        $this->assertSame(BookingWaitlist::STATUS_WAITING, $entry3->fresh()->status);

        Mail::assertSent(WaitlistSlotOfferedMail::class, fn ($m) => $m->hasTo($c2->email));
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $c2->id,
            'type' => 'waitlist_offered',
        ]);

        // Draft waitlist offer appears right inside C2's /profile page (in C2's preferred Persian locale)
        $this->actingAs($c2)->get('/profile')->assertOk()->assertSee('پرداخت بیعانه (سندباکس)');

        // 4. While C2 holds the 10:00 offer, C4 CANNOT double-book 10:00
        $this->actingAs($c4)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot10,
            'deposit_receipt' => UploadedFile::fake()->image('c4.jpg'),
        ])->assertSessionHasErrors('appointment_at');

        // 5. After 5 hours, C2's offer expires -> Artisan command expires C2 and offers 10:00 to C3
        $entry2->update(['offer_expires_at' => now()->subMinute()]);
        $this->artisan('nobatino:expire-waitlist')->assertSuccessful();

        $this->assertSame(BookingWaitlist::STATUS_EXPIRED, $entry2->fresh()->status);
        $this->assertSame(BookingWaitlist::STATUS_OFFERED, $entry3->fresh()->status);
        Mail::assertSent(WaitlistSlotOfferedMail::class, fn ($m) => $m->hasTo($c3->email));

        // 6. C3 confirms offer WITH required receipt photo -> converted to booking awaiting confirmation
        $this->actingAs($c3)->post("/customer/waitlist/{$entry3->id}/confirm", [
            'deposit_receipt' => UploadedFile::fake()->image('wl-receipt.jpg'),
            'deposit_reference' => 'WL-REF-9988',
        ])->assertRedirect();

        $entry3->refresh();
        $this->assertSame(BookingWaitlist::STATUS_CONVERTED, $entry3->status);
        $this->assertNotNull($entry3->converted_booking_id);
        $this->assertDatabaseHas('bookings', [
            'id' => $entry3->converted_booking_id,
            'customer_id' => $c3->id,
            'status' => Booking::STATUS_AWAITING_CONFIRMATION,
            'deposit_reference' => 'WL-REF-9988',
        ]);

        // 7. Customer can leave waitlist
        $this->actingAs($c4)->post('/customer/waitlist', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $slot10,
        ])->assertRedirect();

        $entry4 = BookingWaitlist::where('customer_id', $c4->id)->firstOrFail();
        $this->actingAs($c4)->delete("/customer/waitlist/{$entry4->id}")->assertRedirect();
        $this->assertSame(BookingWaitlist::STATUS_CANCELLED, $entry4->fresh()->status);
    }

    public function test_task9_pending_deposit_receipt_blocks_new_booking_until_confirmed_or_rejected(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $owner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $salon = $owner->salon;
        $service = $salon->activeServices()->firstOrFail();

        $customer = User::create([
            'name' => 'Deposit Guard Customer',
            'email' => 'depositguard@nobatino.test',
            'phone' => '+989125551122',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'email_verified_at' => now(),
            'password' => 'secret1234',
        ]);

        // 1. Customer books with required receipt photo -> awaiting_confirmation
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(4)->setTime(11, 0)->format('Y-m-d\TH:i'),
            'deposit_receipt' => UploadedFile::fake()->image('rec1.jpg'),
            'deposit_reference' => 'RECEIPT-1001',
        ])->assertRedirect(route('customer.bookings.index'));

        $firstBooking = Booking::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame(Booking::STATUS_AWAITING_CONFIRMATION, $firstBooking->status);

        // 2. Trying to book a second appointment while first deposit is unconfirmed is BLOCKED with link
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(5)->setTime(12, 0)->format('Y-m-d\TH:i'),
            'deposit_receipt' => UploadedFile::fake()->image('rec2.jpg'),
        ])->assertSessionHas('error')
            ->assertSessionHas('pending_booking_url', route('customer.bookings.index') . '#booking-' . $firstBooking->id);

        $this->assertSame(1, Booking::where('customer_id', $customer->id)->count());

        // 3. Salon owner rejects deposit receipt -> status becomes deposit_rejected, unblocking customer
        $this->actingAs($owner)->patch("/salon/bookings/{$firstBooking->id}/status", [
            'action' => 'reject_deposit',
            'provider_note' => 'Blurry receipt image, please re-upload.',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_DEPOSIT_REJECTED, $firstBooking->fresh()->status);

        // Customer can now re-upload receipt on the rejected booking
        $this->actingAs($customer)->post("/customer/bookings/{$firstBooking->id}/deposit", [
            'deposit_reference' => 'RECEIPT-1002-CLEAR',
        ])->assertRedirect();
        $this->assertSame(Booking::STATUS_AWAITING_CONFIRMATION, $firstBooking->fresh()->status);

        // 4. Salon owner confirms receipt -> status becomes confirmed, unblocking customer for new bookings
        $this->actingAs($owner)->patch("/salon/bookings/{$firstBooking->id}/status", [
            'action' => 'confirm',
        ])->assertRedirect();
        $this->assertSame(Booking::STATUS_CONFIRMED, $firstBooking->fresh()->status);

        // Now second booking succeeds with receipt photo!
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(5)->setTime(12, 0)->format('Y-m-d\TH:i'),
            'deposit_receipt' => UploadedFile::fake()->image('rec3.jpg'),
        ])->assertRedirect(route('customer.bookings.index'));

        $this->assertSame(2, Booking::where('customer_id', $customer->id)->count());
    }

    public function test_category_matched_photos_semnan_footer_inapp_verification_and_account_delete(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Men's barbershop uses men's photo (salon-1.jpg), Women's salon uses women's photo (salon-5.jpg or salon-2.jpg)
        $mensSalon = Salon::where('category', 'men')->firstOrFail();
        $womensSalon = Salon::where('category', 'women')->firstOrFail();
        $this->assertStringContainsString('salon-1.jpg', $mensSalon->fallbackPhotoUrl());
        $this->assertStringNotContainsString('salon-4.jpg', $womensSalon->fallbackPhotoUrl());
        $this->assertTrue(
            str_contains($womensSalon->fallbackPhotoUrl(), 'salon-5.jpg') || str_contains($womensSalon->fallbackPhotoUrl(), 'salon-2.jpg')
        );

        // 2. Footer shows Semnan, Iran, omits bottom copyright line, and omits lower mobile hero auth buttons
        $this->get('/')
            ->assertOk()
            ->assertSee('Semnan, Iran')
            ->assertDontSee('class="fb"', false)
            ->assertDontSee('class="mob-hero-auth', false);

        // 3. Unverified user goes to /verify-account OTP gate, verifies OTP, and deletes account from /profile/edit
        $user = User::create([
            'name' => 'Iran User',
            'email' => 'iranuser@nobatino.test',
            'phone' => '+989127778899',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'otp_code' => '654321',
            'otp_sent_at' => now(),
            'password' => 'Secret#1234',
        ]);

        // Unverified customer cannot skip straight to /profile
        $this->actingAs($user)
            ->get('/profile')
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($user)
            ->post('/verify-account/otp', ['otp' => '654321'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', __('app.otp_verified_popup'));
        $this->assertNotNull($user->fresh()->email_verified_at);

        // 4. User can delete their own account from /profile/edit
        $this->actingAs($user->fresh())
            ->delete('/profile')
            ->assertRedirect(route('home'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_registration_enforces_real_email_iran_and_silent_pakistan_phones_and_strong_passwords(): void
    {
        Mail::fake();

        // Register page defaults to +98 and does NOT display Pakistan/+92 in UI
        $this->get('/register')
            ->assertOk()
            ->assertSee('value="+98"', false)
            ->assertDontSee('+92')
            ->assertDontSee('Pakistan');

        // 1. Weak password (no symbol) is rejected
        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weakuser@nobatino.test',
            'phone' => '+989123456789',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'WeakPass123',
            'password_confirmation' => 'WeakPass123',
        ])->assertSessionHasErrors('password');

        // 2. Common weak password 12345678 is rejected
        $this->post('/register', [
            'name' => 'Weak User 2',
            'email' => 'weak2@nobatino.test',
            'phone' => '+989123456789',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertSessionHasErrors('password');

        // 3. Unreal Iranian phone (+989000000000) & missing country code & >10-digit Pakistan number are rejected
        foreach (['+989000000000', '09123456789', '+12025550199', '+9230012345678'] as $badPhone) {
            $this->post('/register', [
                'name' => 'Bad Phone User',
                'email' => 'badphone@nobatino.test',
                'phone' => $badPhone,
                'city' => 'Semnan',
                'role' => User::ROLE_CUSTOMER,
                'password' => 'Strong#2026',
                'password_confirmation' => 'Strong#2026',
            ])->assertSessionHasErrors('phone');
        }

        // 4. Valid Pakistan number (+923001234567) is silently accepted and goes to /verify-account
        $this->post('/register', [
            'name' => 'Pakistani Client',
            'email' => 'pakclient@nobatino.test',
            'phone' => '+923001234567',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'Strong#2026',
            'password_confirmation' => 'Strong#2026',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', [
            'email' => 'pakclient@nobatino.test',
            'phone' => '+923001234567',
        ]);
        Mail::assertSent(WelcomeVerifyMail::class, fn ($m) => $m->hasTo('pakclient@nobatino.test'));
    }

    public function test_salon_and_stylist_daily_countdown_caps_and_pro_company_sandbox_upgrade(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $approvedOwner = User::where('email', 'owner@zibatime.test')->firstOrFail();
        $salon = $approvedOwner->salon;
        $salon->update(['pro_expires_at' => null]);
        $service = $salon->activeServices()->firstOrFail();
        $targetDay = now()->addDays(7)->startOfDay();

        // Free salon dashboard displays 20 / 20 remaining reservations initially
        $this->actingAs($approvedOwner)
            ->get('/salon/dashboard')
            ->assertOk()
            ->assertSee('20 / 20')
            ->assertSee('9,000,000');

        $customer = User::create([
            'name' => 'Quota Tester',
            'email' => 'quotatester@nobatino.test',
            'phone' => '+989128887766',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'email_verified_at' => now(),
            'password' => 'Quota#2026!',
        ]);

        // Seed 20 non-cancelled bookings on targetDay -> remaining hits 0 (No reservations left)
        for ($i = 0; $i < 20; $i++) {
            Booking::create([
                'booking_code' => 'BK-LIM-' . $i,
                'customer_id' => $customer->id,
                'bookable_type' => Salon::class,
                'bookable_id' => $salon->id,
                'service_id' => $service->id,
                'appointment_at' => $targetDay->copy()->setTime(9 + (int) ($i / 2), ($i % 2) * 30),
                'total_price' => $service->price,
                'deposit_amount' => $service->deposit_amount,
                'status' => Booking::STATUS_CONFIRMED,
            ]);
        }

        $this->assertSame(0, $salon->fresh()->remainingBookingsOn($targetDay));
        $this->assertTrue($salon->fresh()->hasReachedDailyLimitOn($targetDay));

        // Slot endpoint signals daily_limit_reached = true, remaining_today = 0, and returns empty slots
        $slotsJson = $this->getJson("/providers/salon/{$salon->id}/slots?date=" . $targetDay->format('Y-m-d') . "&service_id={$service->id}")
            ->assertOk();
        $this->assertTrue($slotsJson->json('daily_limit_reached'));
        $this->assertSame(0, $slotsJson->json('remaining_today'));
        $this->assertSame([], $slotsJson->json('slots'));

        // Attempting 21st booking on that date fails validation
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $targetDay->copy()->setTime(20, 0)->format('Y-m-d\TH:i'),
            'payment_method' => 'sandbox',
        ])->assertSessionHasErrors('appointment_at');

        // Salon owner subscribes to Pro via Nobatino Company Payment Sandbox (9,000,000 Toman/month)
        $this->actingAs($approvedOwner)
            ->get('/salon/subscription/sandbox/monthly')
            ->assertOk()
            ->assertSee('Nobatino Company')
            ->assertSee('9,000,000');

        $this->actingAs($approvedOwner)
            ->post('/salon/subscription/sandbox/monthly', [
                'action' => 'pay',
                'card_number' => '6037-9971-0000-1234',
                'cvv2' => '482',
                'exp_month' => '08',
                'exp_year' => '07',
                'otp_code' => '123456',
            ])->assertRedirect(route('salon.dashboard', ['tab' => 'subscription']));

        $salon->refresh();
        $this->assertTrue($salon->isProActive());
        $this->assertFalse($salon->hasReachedDailyLimitOn($targetDay));
        $this->assertStringStartsWith('SBX-PRO-', (string) $salon->pro_last_payment_ref);

        // Pro dashboard renders green Pro Active status and readable Pro Subscription tab (NOT blank gold-on-gold!)
        $this->actingAs($approvedOwner)
            ->get('/salon/dashboard?tab=subscription')
            ->assertOk()
            ->assertSee('Unlimited')
            ->assertSee('Pro Subscription')
            ->assertSee('Pro Active (Manage)');

        // Customer can now book 21st slot cleanly because Pro is active
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => $targetDay->copy()->setTime(20, 0)->format('Y-m-d\TH:i'),
            'payment_method' => 'sandbox',
        ])->assertRedirect();

        // Salon card displays PRO badge
        $this->get('/salons')->assertOk()->assertSee('PRO');

        // ---- Mobile Stylist ("pilot barber") 5/day limit + Pro Plan ----
        $stylistUser = User::where('email', 'stylist@zibatime.test')->firstOrFail();
        $stylist = $stylistUser->mobileStylist;
        $stylistService = $stylist->activeServices()->firstOrFail();

        $this->actingAs($stylistUser)
            ->get('/stylist/dashboard')
            ->assertOk()
            ->assertSee('5 / 5')
            ->assertSee('3,000,000');

        for ($j = 0; $j < 5; $j++) {
            Booking::create([
                'booking_code' => 'BK-STYLIM-' . $j,
                'customer_id' => $customer->id,
                'bookable_type' => MobileStylist::class,
                'bookable_id' => $stylist->id,
                'service_id' => $stylistService->id,
                'appointment_at' => $targetDay->copy()->setTime(9 + $j, 0),
                'customer_address' => 'Semnan, Shahrdari Sq',
                'total_price' => $stylistService->price,
                'deposit_amount' => $stylistService->deposit_amount,
                'status' => Booking::STATUS_CONFIRMED,
            ]);
        }

        $this->assertSame(0, $stylist->fresh()->remainingBookingsOn($targetDay));
        $this->assertTrue($stylist->fresh()->hasReachedDailyLimitOn($targetDay));

        // 6th booking for free Mobile Stylist is blocked
        $this->actingAs($customer)->post('/customer/bookings', [
            'provider_type' => 'mobile_stylist',
            'provider_id' => $stylist->id,
            'service_id' => $stylistService->id,
            'appointment_at' => $targetDay->copy()->setTime(19, 0)->format('Y-m-d\TH:i'),
            'customer_address' => 'Semnan, Shahrdari Sq',
            'payment_method' => 'sandbox',
        ])->assertSessionHasErrors('appointment_at');

        // Mobile Stylist upgrades to Pro Monthly (3,000,000 Toman) via Nobatino Sandbox -> unlimited!
        $this->actingAs($stylistUser)->post('/stylist/subscription/sandbox/stylist_monthly', [
            'action' => 'pay',
            'card_number' => '6037-9971-0000-1234',
            'cvv2' => '482',
            'exp_month' => '08',
            'exp_year' => '07',
            'otp_code' => '123456',
        ])->assertRedirect(route('stylist.dashboard', ['tab' => 'subscription']));

        $this->assertTrue($stylist->fresh()->isProActive());
        $this->assertFalse($stylist->fresh()->hasReachedDailyLimitOn($targetDay));
    }

    public function test_signin_otp_gate_2min_resend_5_attempts_lock_and_verify_by_email(): void
    {
        Mail::fake();

        // 1. Register unverified user -> lands on /verify-account and cannot enter /profile yet
        $this->post('/register', [
            'name' => 'OTP Customer',
            'email' => 'otpclient@nobatino.test',
            'phone' => '+989127771122',
            'city' => 'Semnan',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'OtpPass#2026',
            'password_confirmation' => 'OtpPass#2026',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'otpclient@nobatino.test')->firstOrFail();
        $firstOtp = $user->otp_code;
        $this->assertNotEmpty($firstOtp);

        // Signing out and signing back in while still unverified also sends straight to /verify-account
        $this->post('/logout')->assertRedirect(route('home'));
        $this->post('/login', [
            'email' => 'otpclient@nobatino.test',
            'password' => 'OtpPass#2026',
        ])->assertRedirect(route('verification.notice'));

        // Requesting new OTP before 2 minutes is rejected with cooldown error
        $this->actingAs($user)
            ->post('/verify-account/resend')
            ->assertSessionHasErrors('otp');

        // Pressing "I Have Verified by Email" before clicking email link shows polite notice
        $this->actingAs($user)
            ->post('/verify-account/check-email')
            ->assertSessionHasErrors('email_check');

        // Even if 3+ minutes passed, submitting a wrong OTP resets the 2-minute resend cooldown
        $user->refresh()->update(['otp_sent_at' => now()->subMinutes(3)]);
        $this->actingAs($user->fresh())
            ->post('/verify-account/otp', ['otp' => '000000'])
            ->assertSessionHasErrors('otp');
        $this->assertSame(1, $user->fresh()->otp_attempts);
        $this->actingAs($user->fresh())
            ->post('/verify-account/resend')
            ->assertSessionHasErrors('otp');

        // Entering 4 more wrong OTPs (total 5) triggers lockout with "Please try later"
        for ($a = 2; $a <= 4; $a++) {
            $this->actingAs($user)
                ->post('/verify-account/otp', ['otp' => '000000'])
                ->assertSessionHasErrors('otp');
            $this->assertSame($a, $user->fresh()->otp_attempts);
        }

        // 5th wrong attempt locks out
        $this->actingAs($user)
            ->post('/verify-account/otp', ['otp' => '000000'])
            ->assertSessionHas('error', __('app.otp_try_later_popup'));
        $this->assertNotNull($user->fresh()->otp_locked_until);

        // Even correct OTP or resend is blocked while locked ("Please try later")
        $this->actingAs($user)
            ->post('/verify-account/otp', ['otp' => $firstOtp])
            ->assertSessionHas('error', __('app.otp_try_later_popup'));

        // If mail server is unconfigured/failing, resend reports honest error instead of false success
        $user->refresh()->update(['otp_locked_until' => null, 'otp_attempts' => 0, 'otp_sent_at' => now()->subMinutes(3)]);
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.username' => null]);
        $this->actingAs($user->fresh())
            ->post('/verify-account/resend')
            ->assertSessionHas('error', __('app.otp_send_failed'))
            ->assertSessionHasErrors('otp');

        // Restore working test mailer & rewind cooldown -> Request New OTP works!
        config(['mail.default' => 'array']);
        $user->refresh()->update(['otp_sent_at' => now()->subMinutes(3)]);
        $this->actingAs($user->fresh())
            ->post('/verify-account/resend')
            ->assertSessionHas('success', __('app.otp_resent_success'));

        $newOtp = $user->fresh()->otp_code;
        $this->assertNotEmpty($newOtp);

        // Also test: verifying by email link + pressing "I Have Verified by Email" lets user into /profile
        $verifyUrl = \App\Services\PlatformNotifier::buildVerificationUrl($user->fresh());
        $this->get($verifyUrl)->assertOk()->assertSee('Email Approved & Verified');

        $this->actingAs($user->fresh())
            ->post('/verify-account/check-email')
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', __('app.otp_verified_popup'));

        // Signing out and logging back in once verified MUST NOT ask for OTP again
        $this->post('/logout')->assertRedirect(route('home'));
        $this->post('/login', [
            'email' => 'otpclient@nobatino.test',
            'password' => 'OtpPass#2026',
        ])->assertRedirect(route('profile.edit'));
    }

    public function test_bulletproof_logout_and_clean_sandbox_step4_ui(): void
    {
        $this->seed(DatabaseSeeder::class);
        $salon = Salon::where('status', 'approved')->firstOrFail();
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        // Booking Step 4 omits removed Shaparak green box text
        $this->actingAs($customer)
            ->get('/salons/' . $salon->slug)
            ->assertOk()
            ->assertSee('SANDBOX')
            ->assertDontSee('simulated Shaparak payment gateway sandbox');

        // Unauthenticated GET or POST /logout still redirects straight to homepage, never /login
        $this->post('/logout')->assertRedirect(route('home'));
        $this->get('/logout')->assertRedirect(route('home'));
    }

    public function test_security_report_workflow_and_authorization_guards(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $admin = User::where('role', User::ROLE_PLATFORM_OWNER)->firstOrFail();
        $salon = Salon::where('status', 'approved')->firstOrFail();
        $service = $salon->activeServices()->firstOrFail();

        // 1. Customer can submit a report on an approved active salon; duplicate open report is blocked
        $this->actingAs($customer)
            ->post('/reports', [
                'reportable_type' => 'salon',
                'reportable_id' => $salon->id,
                'reason' => 'Misleading price',
                'details' => 'Posted higher price at venue.',
            ])->assertRedirect();

        $this->actingAs($customer)
            ->post('/reports', [
                'reportable_type' => 'salon',
                'reportable_id' => $salon->id,
                'reason' => 'Duplicate spam',
                'details' => 'Trying duplicate open report.',
            ])->assertSessionHas('error');

        // 2. Admin can open Reports tab on dashboard, see target salon & reporter, and resolve it
        $report = Report::where('reason', 'Misleading price')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('admin-pane-reports', false)
            ->assertSee('Misleading price')
            ->assertSee($salon->displayName());

        $this->actingAs($admin)
            ->patch("/admin/reports/{$report->id}", [
                'status' => Report::STATUS_RESOLVED,
                'admin_resolution_note' => 'Verified and warned.',
            ])->assertRedirect();

        $this->assertSame(Report::STATUS_RESOLVED, $report->fresh()->status);

        // 3. Non-admin customer is blocked (403) from admin dashboard & report moderation
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->patch("/admin/reports/{$report->id}", ['status' => Report::STATUS_DISMISSED])->assertForbidden();

        // 4. Cancelled booking cannot be forced back to confirmed via sandbox POST
        $cancelled = Booking::create([
            'booking_code' => 'BK-SEC-CANCEL',
            'customer_id' => $customer->id,
            'bookable_type' => Salon::class,
            'bookable_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(4)->setTime(15, 0),
            'total_price' => $service->price,
            'deposit_amount' => $service->deposit_amount,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->actingAs($customer)->post("/customer/payments/sandbox/{$cancelled->id}", [
            'action' => 'pay',
            'card_number' => '6037-9971-0000-1234',
            'cvv2' => '482',
            'exp_month' => '08',
            'exp_year' => '07',
            'otp_code' => '123456',
        ])->assertRedirect(route('customer.bookings.index'));
        $this->assertSame(Booking::STATUS_CANCELLED, $cancelled->fresh()->status);

        // 5. Suspended owner's salon is blocked from direct slot lookup & booking POST
        $salon->owner->update(['is_active' => false]);
        $this->getJson("/providers/salon/{$salon->id}/slots?date=" . now()->addDays(5)->format('Y-m-d'))
            ->assertNotFound();
    }
}
