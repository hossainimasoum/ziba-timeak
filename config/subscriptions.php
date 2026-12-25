<?php

return [
    'trial_days' => (int) env('SALON_TRIAL_DAYS', 30),

    'daily_free_limit' => (int) env('SALON_DAILY_FREE_LIMIT', 20),

    'plans' => [
        'monthly' => [
            'key' => 'monthly',
            'name_en' => 'Pro Monthly',
            'name_fa' => 'اشتراک پرو ماهانه',
            'badge_en' => 'Most Flexible',
            'badge_fa' => 'منعطف',
            'price' => 9000000,
            'duration_days' => 30,
            'popular' => false,
            'benefits_en' => [
                'Unlimited daily reservations (removes 20/day cap)',
                'Verified PRO badge on all salon cards & search',
                'Priority ranking above free salons in /salons',
                'Unlimited work portfolio gallery & priority waitlist',
            ],
            'benefits_fa' => [
                'رزرو نامحدود روزانه (حذف سقف ۲۰ نوبت در روز)',
                'نشان رسمی PRO روی کارت سالن و نتایج جستجو',
                'نمایش در اولویت بالاتر لیست سالن‌ها',
                'گالری نمونه کار نامحدود و اولویت در لیست انتظار',
            ],
        ],
        'quarterly' => [
            'key' => 'quarterly',
            'name_en' => 'Pro 3-Month',
            'name_fa' => 'اشتراک پرو سه‌ماهه',
            'badge_en' => 'Most Popular — Save 3M',
            'badge_fa' => 'پرفروش‌ترین — ۳ میلیون تخفیف',
            'price' => 24000000,
            'duration_days' => 90,
            'popular' => true,
            'benefits_en' => [
                'All Pro Monthly benefits + Unlimited daily bookings',
                'Homepage Top Salons Spotlight boost',
                'Lower effective rate (8M Toman/month)',
                'Dedicated priority support from Nobatino team',
            ],
            'benefits_fa' => [
                'تمامی امکانات پرو ماهانه + رزرو نامحدود روزانه',
                'نمایش ویژه در بخش سالن‌های برتر صفحه اول',
                'هزینه ماهانه کمتر (۸ میلیون تومان در ماه)',
                'پشتیبانی اختصاصی و سریع تیم نوبتینو',
            ],
        ],
        'annual' => [
            'key' => 'annual',
            'name_en' => 'Pro Annual VIP',
            'name_fa' => 'اشتراک پرو سالانه VIP',
            'badge_en' => '2 Months Free',
            'badge_fa' => '۲ ماه رایگان',
            'price' => 90000000,
            'duration_days' => 365,
            'popular' => false,
            'benefits_en' => [
                'Full 12 months of unlimited daily reservations',
                'Top VIP Crown placement across the entire platform',
                'Save 18,000,000 Toman compared to monthly billing',
                'Priority onboarding & VIP merchant protection',
            ],
            'benefits_fa' => [
                '۱۲ ماه کامل رزرو نامحدود روزانه بدون سقف',
                'بالاترین اولویت نمایش VIP در سراسر پلتفرم',
                '۱۸ میلیون تومان صرفه‌جویی نسبت به پرداخت ماهانه',
                'پشتیبانی VIP و حفاظت از برند سالن',
            ],
        ],
    ],
];
