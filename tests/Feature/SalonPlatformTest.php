<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Report;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $salon = Salon::where('status', 'approved')->firstOrFail();
        $service = $salon->activeServices()->firstOrFail();

        $this->actingAs($customer);

        // Book without deposit first -> pending_deposit
        $this->post('/customer/bookings', [
            'provider_type' => 'salon',
            'provider_id' => $salon->id,
            'service_id' => $service->id,
            'appointment_at' => now()->addDays(4)->format('Y-m-d H:i'),
        ])->assertRedirect(route('customer.bookings.index'));

        $booking = Booking::latest('id')->firstOrFail();
        $this->assertSame(Booking::STATUS_PENDING_DEPOSIT, $booking->status);

        // Submit manual deposit reference -> awaiting_confirmation
        $this->post("/customer/bookings/{$booking->id}/deposit", [
            'deposit_reference' => 'TRX-55443322',
            'deposit_receipt_note' => 'Paid from Mellat card',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame(Booking::STATUS_AWAITING_CONFIRMATION, $booking->status);
        $this->assertSame('TRX-55443322', $booking->deposit_reference);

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
            'name_en' => 'Keratin Mask',
            'name_fa' => 'ماسک کراتینه',
            'duration_minutes' => 30,
            'price' => 300000,
            'deposit_amount' => 50000,
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('services', ['name_en' => 'Keratin Mask']);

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
        $stylist = MobileStylist::where('status', 'approved')->firstOrFail();
        $service = $stylist->activeServices()->firstOrFail();

        // Booking mobile stylist without address fails validation
        $this->actingAs($customer)
            ->post('/customer/bookings', [
                'provider_type' => 'mobile_stylist',
                'provider_id' => $stylist->id,
                'service_id' => $service->id,
                'appointment_at' => now()->addDays(2)->format('Y-m-d H:i'),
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
}
