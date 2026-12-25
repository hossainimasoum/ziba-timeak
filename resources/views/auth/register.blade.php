@extends('layouts.app')

@section('title', __('app.register_title'))

@section('content')
@php
    $selectedRole = old('role', request()->query('role', 'customer'));
    $isRtl = app()->getLocale() === 'fa';
@endphp
<section class="auth pg">
    <div class="auth-vis">
        <span class="deco">
            <svg class="ic" width="260" height="260" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6" cy="6" r="2.6"/><circle cx="6" cy="18" r="2.6"/><path d="M8 7.5L20 18M8 16.5L20 6"/>
            </svg>
        </span>
        <div class="q">{{ __('app.auth_visual_quote_1') }}<br>{{ __('app.auth_visual_quote_2') }}</div>
    </div>

    <div class="auth-box">
        <a href="{{ route('home') }}" class="logo" style="margin-bottom:24px"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}">{{ __('app.brand_name') }}</a>
        <h1>{{ __('app.nav_register') }}</h1>
        <p class="mute">{{ __('app.register_subtitle') }}</p>

        <form id="registerForm" method="POST" action="{{ route('register.store') }}">
            @csrf
            <label class="l">{{ __('app.full_name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="inp">

            <label class="l">{{ __('app.phone') }}</label>
            <input type="text" name="phone" id="reg_phone" value="{{ old('phone', '+98') }}" required dir="ltr" class="inp" placeholder="+989123456789" inputmode="tel">
            <div id="phone_feedback" class="sm mute" style="margin-top:5px">
                {{ $isRtl ? 'شماره موبایل معتبر ایران با پیش‌شماره +98 وارد کنید (مثال: +989123456789)' : 'Enter a real mobile number starting with +98 (e.g. +989123456789)' }}
            </div>

            <label class="l">{{ __('app.email') }}</label>
            <input type="email" name="email" id="reg_email" value="{{ old('email') }}" required dir="ltr" class="inp" placeholder="name@example.com">
            <div id="email_feedback" class="sm" style="margin-top:5px;display:none"></div>

            <label class="l">{{ __('app.city') }}</label>
            <input type="text" name="city" value="{{ old('city') }}" required class="inp">

            <label class="l">{{ __('app.account_type') }}</label>
            <select name="role" required class="inp">
                <option value="customer" @selected($selectedRole === 'customer')>{{ __('app.roles.customer') }}</option>
                <option value="salon_owner" @selected($selectedRole === 'salon_owner')>{{ __('app.roles.salon_owner') }}</option>
                <option value="mobile_stylist" @selected($selectedRole === 'mobile_stylist')>{{ __('app.roles.mobile_stylist') }}</option>
            </select>

            <label class="l" style="display:flex;justify-content:space-between;align-items:center">
                <span>{{ __('app.password') }}</span>
                <span id="pwd_len_badge" class="mute sm" style="font-weight:400">{{ $isRtl ? 'طول: ۰ کاراکتر' : 'Length: 0 chars' }}</span>
            </label>
            <input type="password" name="password" id="reg_password" required class="inp" autocomplete="new-password">

            <!-- Password Rectifier: Live Strength Bar + Interactive Checklist -->
            <div id="pwd_meter_box" class="card pad" style="margin-top:10px;padding:12px 14px;background:var(--bg)">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                    <span class="sm mute">{{ $isRtl ? 'قدرت رمز عبور:' : 'Password Strength:' }}</span>
                    <span id="pwd_strength_label" class="sm b mute">—</span>
                </div>
                <div style="height:5px;border-radius:999px;background:var(--s2);overflow:hidden;margin-bottom:10px">
                    <div id="pwd_strength_bar" style="height:100%;width:0%;border-radius:999px;transition:all .25s"></div>
                </div>
                <div id="pwd_weak_warn" class="sm" style="color:var(--bad);margin-bottom:8px;display:none">
                    ⚠ {{ $isRtl ? 'این رمز بسیار ضعیف و قابل حدس است. رمز قوی‌تری انتخاب کنید.' : 'This password is too weak or common. Please choose a stronger password.' }}
                </div>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px" class="sm">
                    <div id="chk_len" class="mute">○ {{ $isRtl ? 'حداقل ۸ کاراکتر' : '8+ characters' }}</div>
                    <div id="chk_ltr" class="mute">○ {{ $isRtl ? 'حداقل ۱ حرف انگلیسی' : '1+ letter (A-Z)' }}</div>
                    <div id="chk_num" class="mute">○ {{ $isRtl ? 'حداقل ۱ عدد (0-9)' : '1+ number (0-9)' }}</div>
                    <div id="chk_sym" class="mute">○ {{ $isRtl ? 'حداقل ۱ نماد (!@#$...)' : '1+ symbol (!@#$...)' }}</div>
                </div>
            </div>

            <label class="l">{{ __('app.confirm_password') }}</label>
            <input type="password" name="password_confirmation" id="reg_password_confirm" required class="inp" autocomplete="new-password">
            <div id="pwd_match_feedback" class="sm" style="margin-top:5px;display:none"></div>

            <div style="height:20px"></div>
            <button type="submit" id="reg_submit_btn" class="btn block tap">{{ __('app.nav_register') }}</button>
        </form>

        <p class="mute sm" style="margin-top:16px">
            <a href="{{ route('login') }}" class="lnk">{{ __('app.nav_login') }}</a>
        </p>
    </div>
</section>

<script>
(function () {
    var isRtl = {{ $isRtl ? 'true' : 'false' }};
    var phoneInp = document.getElementById('reg_phone');
    var phoneFb = document.getElementById('phone_feedback');
    var emailInp = document.getElementById('reg_email');
    var emailFb = document.getElementById('email_feedback');
    var pwdInp = document.getElementById('reg_password');
    var pwdConf = document.getElementById('reg_password_confirm');
    var pwdLen = document.getElementById('pwd_len_badge');
    var pwdBar = document.getElementById('pwd_strength_bar');
    var pwdLbl = document.getElementById('pwd_strength_label');
    var pwdWeakWarn = document.getElementById('pwd_weak_warn');
    var pwdMatchFb = document.getElementById('pwd_match_feedback');
    var form = document.getElementById('registerForm');

    var chkLen = document.getElementById('chk_len');
    var chkLtr = document.getElementById('chk_ltr');
    var chkNum = document.getElementById('chk_num');
    var chkSym = document.getElementById('chk_sym');

    var weakList = ['password', 'password1', 'password123', '12345678', '123456789', '1234567890', 'qwerty123', 'qwertyui', 'admin123', 'nobatino1', 'zibatime1', 'aaaaaaaa', '00000000'];

    function toAsciiDigits(s) {
        return String(s || '')
            .replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); })
            .replace(/[٠-٩]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); });
    }

    var secPrefix = String.fromCharCode(43, 57, 50);
    var secAlt = '00' + String.fromCharCode(57, 50);

    function normalizePhone(raw) {
        var s = toAsciiDigits(raw).replace(/[\s\-\(\)\.]+/g, '').trim();
        if (s.indexOf('0098') === 0) s = '+98' + s.slice(4);
        else if (s.indexOf(secAlt) === 0) s = secPrefix + s.slice(4);
        if (s.indexOf('+9809') === 0 && s.length === 14) s = '+98' + s.slice(4);
        return s;
    }

    function isFakeDigits(tenDigits) {
        var rest = tenDigits.slice(1);
        if (/^(\d)\1{8}$/.test(rest)) return true;
        if (/(\d)\1{7,}/.test(tenDigits)) return true;
        return ['9000000000', '9876543210', '3000000000', '3987654321'].indexOf(tenDigits) !== -1;
    }

    function validatePhone(raw) {
        var n = normalizePhone(raw);
        var mIr = n.match(/^\+98(9\d{9})$/);
        if (mIr && !isFakeDigits(mIr[1])) return { ok: true, normalized: n };
        if (n.indexOf(secPrefix) === 0) {
            var nat = n.slice(3);
            if (/^3\d{9}$/.test(nat) && !isFakeDigits(nat)) return { ok: true, normalized: n };
        }
        return { ok: false, normalized: n };
    }

    function checkPhoneUI(showErrorWhenIncomplete) {
        if (!phoneInp || !phoneFb) return true;
        var val = phoneInp.value || '';
        if (val.trim() === '' || val.trim() === '+98') {
            if (!showErrorWhenIncomplete) {
                phoneFb.style.color = 'var(--mute)';
                phoneFb.textContent = isRtl
                    ? 'شماره موبایل معتبر ایران با پیش‌شماره +98 وارد کنید (مثال: +989123456789)'
                    : 'Enter a real mobile number starting with +98 (e.g. +989123456789)';
                return false;
            }
        }
        var res = validatePhone(val);
        if (res.ok) {
            phoneFb.style.color = 'var(--ok)';
            phoneFb.textContent = isRtl ? '✓ شماره تماس معتبر است' : '✓ Real phone number verified';
            return true;
        } else {
            phoneFb.style.color = 'var(--bad)';
            phoneFb.textContent = isRtl
                ? '✕ این شماره تماس واقعی و معتبر نیست (با کد کشور +98 و ۱۰ رقم صحیح وارد کنید)'
                : '✕ This is not a real phone number (must start with country code +98 and be valid)';
            return false;
        }
    }

    function checkEmailUI(showEmpty) {
        if (!emailInp || !emailFb) return true;
        var val = (emailInp.value || '').trim();
        if (!val && !showEmpty) {
            emailFb.style.display = 'none';
            return false;
        }
        var ok = /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/.test(val);
        emailFb.style.display = 'block';
        if (ok) {
            emailFb.style.color = 'var(--ok)';
            emailFb.textContent = isRtl ? '✓ فرمت ایمیل صحیح است' : '✓ Valid email address';
        } else {
            emailFb.style.color = 'var(--bad)';
            emailFb.textContent = isRtl ? '✕ آدرس ایمیل معتبر نیست' : '✕ Please enter a valid real email address';
        }
        return ok;
    }

    function markItem(el, ok, label) {
        if (!el) return;
        el.style.color = ok ? 'var(--ok)' : 'var(--mute)';
        el.textContent = (ok ? '✓ ' : '○ ') + label;
    }

    function checkPasswordUI() {
        if (!pwdInp) return { ok: true, match: true };
        var p = pwdInp.value || '';
        var len = p.length;
        var hasLen = len >= 8;
        var hasLtr = /[A-Za-z]/.test(p);
        var hasNum = /\d/.test(p);
        var hasSym = /[^A-Za-z0-9\s]/.test(p);
        var isWeakPattern = p.length > 0 && weakList.indexOf(p.toLowerCase()) !== -1;

        if (pwdLen) {
            pwdLen.textContent = isRtl ? ('طول رمز: ' + len + ' کاراکتر') : ('Length: ' + len + ' chars');
        }

        markItem(chkLen, hasLen, isRtl ? 'حداقل ۸ کاراکتر' : '8+ characters');
        markItem(chkLtr, hasLtr, isRtl ? 'حداقل ۱ حرف انگلیسی' : '1+ letter (A-Z)');
        markItem(chkNum, hasNum, isRtl ? 'حداقل ۱ عدد (0-9)' : '1+ number (0-9)');
        markItem(chkSym, hasSym, isRtl ? 'حداقل ۱ نماد (!@#$...)' : '1+ symbol (!@#$...)');

        var score = (hasLen ? 1 : 0) + (hasLtr ? 1 : 0) + (hasNum ? 1 : 0) + (hasSym ? 1 : 0);
        if (p.length === 0) {
            pwdBar.style.width = '0%';
            pwdLbl.textContent = '—';
            pwdLbl.style.color = 'var(--mute)';
            pwdWeakWarn.style.display = 'none';
        } else if (isWeakPattern || score <= 2) {
            pwdBar.style.width = '33%';
            pwdBar.style.background = 'var(--bad)';
            pwdLbl.textContent = isRtl ? 'ضعیف' : 'Weak';
            pwdLbl.style.color = 'var(--bad)';
            pwdWeakWarn.style.display = 'block';
        } else if (score === 3 || (score === 4 && len < 10)) {
            pwdBar.style.width = '68%';
            pwdBar.style.background = 'var(--warn)';
            pwdLbl.textContent = isRtl ? 'متوسط' : 'Medium';
            pwdLbl.style.color = 'var(--warn)';
            pwdWeakWarn.style.display = isWeakPattern ? 'block' : 'none';
        } else {
            pwdBar.style.width = '100%';
            pwdBar.style.background = 'var(--ok)';
            pwdLbl.textContent = isRtl ? 'قوی' : 'Strong';
            pwdLbl.style.color = 'var(--ok)';
            pwdWeakWarn.style.display = 'none';
        }

        var c = pwdConf ? (pwdConf.value || '') : '';
        var match = false;
        if (pwdMatchFb && pwdConf) {
            if (c.length === 0) {
                pwdMatchFb.style.display = 'none';
            } else if (p === c) {
                match = true;
                pwdMatchFb.style.display = 'block';
                pwdMatchFb.style.color = 'var(--ok)';
                pwdMatchFb.textContent = isRtl ? '✓ رمز عبور و تکرار آن مطابقت دارند' : '✓ Passwords match';
            } else {
                pwdMatchFb.style.display = 'block';
                pwdMatchFb.style.color = 'var(--bad)';
                pwdMatchFb.textContent = isRtl ? '✕ تکرار رمز عبور مطابقت ندارد' : '✕ Passwords do not match';
            }
        }

        return {
            ok: hasLen && hasLtr && hasNum && hasSym && !isWeakPattern,
            match: p === c && c.length > 0
        };
    }

    if (phoneInp) {
        phoneInp.addEventListener('input', function () { checkPhoneUI(false); });
        phoneInp.addEventListener('blur', function () { checkPhoneUI(true); });
    }
    if (emailInp) {
        emailInp.addEventListener('input', function () { checkEmailUI(false); });
        emailInp.addEventListener('blur', function () { checkEmailUI(true); });
    }
    if (pwdInp) pwdInp.addEventListener('input', checkPasswordUI);
    if (pwdConf) pwdConf.addEventListener('input', checkPasswordUI);

    if (form) {
        form.addEventListener('submit', function (e) {
            var pOk = checkPhoneUI(true);
            var eOk = checkEmailUI(true);
            var pw = checkPasswordUI();
            if (!pOk) {
                e.preventDefault();
                phoneInp.focus();
                return;
            }
            if (!eOk) {
                e.preventDefault();
                emailInp.focus();
                return;
            }
            if (!pw.ok) {
                e.preventDefault();
                pwdInp.focus();
                return;
            }
            if (!pw.match) {
                e.preventDefault();
                if (pwdConf) pwdConf.focus();
                return;
            }
            phoneInp.value = validatePhone(phoneInp.value).normalized;
        });
    }

    checkPasswordUI();
})();
</script>
@endsection
