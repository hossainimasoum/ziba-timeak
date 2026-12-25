<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingMessage;
use App\Models\MobileStylist;
use App\Models\Report;
use App\Models\Review;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Platform Founder',
            'email' => 'founder@zibatime.test',
            'phone' => '+989120000000',
            'city' => 'Tehran',
            'role' => User::ROLE_PLATFORM_OWNER,
            'preferred_locale' => 'en',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $admin = User::create([
            'name' => 'Admin Manager',
            'email' => 'admin@zibatime.test',
            'phone' => '+989120000001',
            'city' => 'Tehran',
            'role' => User::ROLE_ADMIN,
            'preferred_locale' => 'en',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $customer = User::create([
            'name' => 'Amir Rezaei',
            'email' => 'customer@zibatime.test',
            'phone' => '+989121112233',
            'city' => 'Tehran',
            'role' => User::ROLE_CUSTOMER,
            'preferred_locale' => 'en',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $owner1 = User::create([
            'name' => 'Kaveh Sharifi',
            'email' => 'owner@zibatime.test',
            'phone' => '+989123334455',
            'city' => 'Tehran',
            'role' => User::ROLE_SALON_OWNER,
            'preferred_locale' => 'en',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $owner2 = User::create([
            'name' => 'Negin Moradi',
            'email' => 'owner2@zibatime.test',
            'phone' => '+989124445566',
            'city' => 'Shiraz',
            'role' => User::ROLE_SALON_OWNER,
            'preferred_locale' => 'fa',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $owner3 = User::create([
            'name' => 'Aria Karimi',
            'email' => 'pending-owner@zibatime.test',
            'phone' => '+989125556677',
            'city' => 'Isfahan',
            'role' => User::ROLE_SALON_OWNER,
            'preferred_locale' => 'fa',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $stylistUser1 = User::create([
            'name' => 'Arman Hoseini',
            'email' => 'stylist@zibatime.test',
            'phone' => '+989126667788',
            'city' => 'Tehran',
            'role' => User::ROLE_MOBILE_STYLIST,
            'preferred_locale' => 'en',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $stylistUser2 = User::create([
            'name' => 'Sara Ahmadi',
            'email' => 'stylist2@zibatime.test',
            'phone' => '+989127778899',
            'city' => 'Tehran',
            'role' => User::ROLE_MOBILE_STYLIST,
            'preferred_locale' => 'fa',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        // Salons
        $mensSalon = Salon::create([
            'owner_id' => $owner1->id,
            'slug' => 'royal-blade-barbershop',
            'name_en' => 'Royal Blade Barbershop',
            'name_fa' => 'آرایشگاه مردانه رویال بلید',
            'category' => 'men',
            'city_en' => 'Tehran',
            'city_fa' => 'تهران',
            'address_en' => 'Jordan Blvd, No. 42, Floor 1',
            'address_fa' => 'بلوار جردن، پلاک ۴۲، طبقه اول',
            'phone' => '+982122001122',
            'description_en' => 'Precision fades, classic scissor cuts, hot towel shaves, and beard grooming.',
            'description_fa' => 'کوتاهی تخصصی مو، فید حرفه‌ای، اصلاح ریش و حوله داغ با جدیدترین متدها.',
            'opening_hours' => '09:30 - 22:00',
            'deposit_card_info' => 'Card: 6037-9975-1234-5678 (Kaveh Sharifi) - Transfer deposit & enter tracking code.',
            'status' => 'approved',
            'trial_ends_at' => now()->addDays(30),
        ]);

        $womensSalon = Salon::create([
            'owner_id' => $owner2->id,
            'slug' => 'negin-beauty-lounge',
            'name_en' => 'Negin Beauty Lounge',
            'name_fa' => 'سالن زیبایی نگین',
            'category' => 'women',
            'city_en' => 'Shiraz',
            'city_fa' => 'شیراز',
            'address_en' => 'Eram Blvd, Alley 8, Villa 14',
            'address_fa' => 'بلوار ارم، کوچه ۸، ویلای ۱۴',
            'phone' => '+987132228899',
            'description_en' => 'Luxury hair coloring, balayage, keratin treatment, bridal makeup, and manicure.',
            'description_fa' => 'رنگ و مش تخصصی، بالیاژ، کراتینه، میکاپ عروس و خدمات ناخن در محیطی آرام.',
            'opening_hours' => '10:00 - 20:30',
            'deposit_card_info' => 'Card: 6219-8610-9876-5432 (Negin Moradi)',
            'status' => 'approved',
            'trial_ends_at' => now()->addDays(30),
        ]);

        Salon::create([
            'owner_id' => $owner3->id,
            'slug' => 'aria-unisex-studio',
            'name_en' => 'Aria Unisex Studio',
            'name_fa' => 'استودیو آرایش آریا',
            'category' => 'unisex',
            'city_en' => 'Isfahan',
            'city_fa' => 'اصفهان',
            'address_en' => 'Chaharbagh Bala, Unit 3',
            'address_fa' => 'چهارباغ بالا، مجتمع ۳',
            'phone' => '+983136661100',
            'description_en' => 'Modern styling studio awaiting admin verification.',
            'description_fa' => 'استودیو مدرن آرایش و پیرایش در انتظار تأیید ادمین.',
            'opening_hours' => '10:00 - 21:00',
            'deposit_card_info' => 'Card: 5022-2910-1122-3344',
            'status' => 'pending',
            'trial_ends_at' => now()->addDays(30),
        ]);

        // Mobile Stylists
        $mobileBarber = MobileStylist::create([
            'user_id' => $stylistUser1->id,
            'slug' => 'arman-mobile-barber',
            'display_name_en' => 'Arman Mobile Barber',
            'display_name_fa' => 'آرمان آرایشگر سیار مردانه',
            'specialty' => 'mens_barber',
            'city_en' => 'Tehran',
            'city_fa' => 'تهران',
            'coverage_areas_en' => 'Saadat Abad, Shahrak-e Gharb, Vanak, Jordan',
            'coverage_areas_fa' => 'سعادت‌آباد، شهرک غرب، ونک، جردن',
            'max_radius_km' => 18,
            'travel_fee' => 150000,
            'phone' => '+989126667788',
            'bio_en' => '10 years experience offering sanitized home & office grooming for men.',
            'bio_fa' => '۱۰ سال سابقه پیرایش حرفه‌ای در منزل و محل کار با ابزار استریل.',
            'deposit_card_info' => 'Card: 6104-3377-4455-6677 (Arman Hoseini)',
            'is_available' => true,
            'status' => 'approved',
        ]);

        $mobileStylist = MobileStylist::create([
            'user_id' => $stylistUser2->id,
            'slug' => 'sara-mobile-stylist',
            'display_name_en' => 'Sara Hair & Makeup At-Home',
            'display_name_fa' => 'سارا خدمات مو و میکاپ در منزل',
            'specialty' => 'womens_stylist',
            'city_en' => 'Tehran',
            'city_fa' => 'تهران',
            'coverage_areas_en' => 'Niavaran, Zaferanieh, Pasdaran, Tajrish',
            'coverage_areas_fa' => 'نیاوران، زعفرانیه، پاسداران، تجریش',
            'max_radius_km' => 15,
            'travel_fee' => 250000,
            'phone' => '+989127778899',
            'bio_en' => 'Certified bridal and event hair stylist serving North Tehran.',
            'bio_fa' => 'شینیون، براشینگ و میکاپ تخصصی در منزل ویژه شمال تهران.',
            'deposit_card_info' => 'Card: 6274-1211-8899-0011 (Sara Ahmadi)',
            'is_available' => true,
            'status' => 'approved',
        ]);

        // Services (single name & single description, while keeping legacy columns synced)
        $s1 = $mensSalon->services()->create([
            'name' => 'اصلاح مو و استایل ریش ویژه',
            'description' => 'کوتاهی تخصصی، مرتب‌سازی ریش، شست‌وشو و حالت‌دهی.',
            'name_en' => 'Executive Haircut & Beard Styling',
            'name_fa' => 'اصلاح مو و استایل ریش ویژه',
            'description_en' => 'Fade or scissor cut, beard trim, wash, and styling.',
            'description_fa' => 'کوتاهی تخصصی، مرتب‌سازی ریش، شست‌وشو و حالت‌دهی.',
            'duration_minutes' => 50,
            'price' => 650000,
            'deposit_amount' => 150000,
            'is_active' => true,
        ]);

        $s2 = $mensSalon->services()->create([
            'name' => 'اصلاح کلاسیک با حوله داغ',
            'description' => 'اصلاح سنتی با حوله داغ و فوم مراقبتی پوست.',
            'name_en' => 'Classic Hot Towel Shave',
            'name_fa' => 'اصلاح کلاسیک با حوله داغ',
            'duration_minutes' => 35,
            'price' => 420000,
            'deposit_amount' => 100000,
            'is_active' => true,
        ]);

        $s3 = $womensSalon->services()->create([
            'name' => 'بالیاژ و براق‌کننده مو',
            'description' => 'رنگ و بالیاژ تخصصی با مواد بدون آمونیاک و احیای مو.',
            'name_en' => 'Balayage & Gloss Treatment',
            'name_fa' => 'بالیاژ و براق‌کننده مو',
            'duration_minutes' => 150,
            'price' => 3800000,
            'deposit_amount' => 800000,
            'is_active' => true,
        ]);

        $s4 = $mobileBarber->services()->create([
            'name' => 'اصلاح و فید مردانه در منزل',
            'description' => 'پیرایش کامل مردانه در منزل یا محل کار با ابزار استریل.',
            'name_en' => 'At-Home Men Haircut & Fade',
            'name_fa' => 'اصلاح و فید مردانه در منزل',
            'duration_minutes' => 45,
            'price' => 700000,
            'deposit_amount' => 200000,
            'is_active' => true,
        ]);

        $mobileStylist->services()->create([
            'name' => 'براشینگ و شینیون مجلسی در منزل',
            'description' => 'شینیون و براشینگ حرفه‌ای ویژه مهمانی و مراسم.',
            'name_en' => 'Home Blowout & Event Styling',
            'name_fa' => 'براشینگ و شینیون مجلسی در منزل',
            'duration_minutes' => 75,
            'price' => 1400000,
            'deposit_amount' => 350000,
            'is_active' => true,
        ]);

        // Bookings & Reviews
        $completedBooking = Booking::create([
            'booking_code' => 'BK-20261210-1001',
            'customer_id' => $customer->id,
            'bookable_type' => Salon::class,
            'bookable_id' => $mensSalon->id,
            'service_id' => $s1->id,
            'appointment_at' => now()->subDays(2),
            'total_price' => $s1->price,
            'deposit_amount' => $s1->deposit_amount,
            'deposit_reference' => 'TRX-99881122',
            'deposit_receipt_note' => 'Paid via mobile banking',
            'deposit_submitted_at' => now()->subDays(3),
            'status' => Booking::STATUS_COMPLETED,
        ]);

        Review::create([
            'booking_id' => $completedBooking->id,
            'customer_id' => $customer->id,
            'reviewable_type' => Salon::class,
            'reviewable_id' => $mensSalon->id,
            'rating' => 5,
            'comment' => 'Clean shop, on time, and sharp fade!',
            'is_visible' => true,
        ]);

        $pendingBooking = Booking::create([
            'booking_code' => 'BK-20261215-2044',
            'customer_id' => $customer->id,
            'bookable_type' => Salon::class,
            'bookable_id' => $mensSalon->id,
            'service_id' => $s2->id,
            'appointment_at' => now()->addDays(2)->setTime(16, 0),
            'total_price' => $s2->price,
            'deposit_amount' => $s2->deposit_amount,
            'deposit_reference' => 'TRX-44556677',
            'deposit_receipt_note' => 'Card ending 4321 at 14:15',
            'deposit_submitted_at' => now()->subHours(2),
            'status' => Booking::STATUS_AWAITING_CONFIRMATION,
        ]);

        BookingMessage::create([
            'booking_id' => $pendingBooking->id,
            'sender_id' => $customer->id,
            'message_type' => BookingMessage::TYPE_TEXT,
            'message' => 'Hi! I transferred the deposit and would like a classic low fade.',
        ]);

        UserNotification::create([
            'user_id' => $owner1->id,
            'type' => 'chat_message',
            'title_en' => 'New message: BK-20261215-2044',
            'title_fa' => 'پیام جدید: BK-20261215-2044',
            'body_en' => 'Customer sent a message regarding their appointment.',
            'body_fa' => 'مشتری پیامی درباره نوبت خود ارسال کرد.',
            'link' => '/bookings/' . $pendingBooking->id . '/chat',
        ]);

        Booking::create([
            'booking_code' => 'BK-20261216-3099',
            'customer_id' => $customer->id,
            'bookable_type' => MobileStylist::class,
            'bookable_id' => $mobileBarber->id,
            'service_id' => $s4->id,
            'appointment_at' => now()->addDays(3)->setTime(11, 30),
            'customer_address' => 'Saadat Abad, Sarv Square, Building 12, Unit 4',
            'total_price' => (float) $s4->price + (float) $mobileBarber->travel_fee,
            'deposit_amount' => $s4->deposit_amount,
            'deposit_reference' => 'TRX-77880011',
            'deposit_submitted_at' => now()->subHour(),
            'status' => Booking::STATUS_AWAITING_CONFIRMATION,
        ]);

        // Sample Report for Admin Panel
        Report::create([
            'reporter_id' => $customer->id,
            'reportable_type' => Salon::class,
            'reportable_id' => $womensSalon->id,
            'reason' => 'Updated opening hours request',
            'details' => 'Please verify Friday opening hours shown on the listing.',
            'status' => Report::STATUS_OPEN,
        ]);
    }
}
