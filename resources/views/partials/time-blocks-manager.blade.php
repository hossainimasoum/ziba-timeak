@php
    $isRtl = app()->getLocale() === 'fa';
    $providerObj = $provider ?? auth()->user()?->salon ?? auth()->user()?->mobileStylist;
    $weeklySchedule = $providerObj ? $providerObj->resolvedWorkingSchedule() : [];
    $scheduleAction = $scheduleRoute ?? (auth()->user()?->role === 'mobile_stylist' ? route('stylist.schedule.save') : route('salon.schedule.save'));

    $weekDays = [
        'sat' => ['fa' => 'شنبه', 'en' => 'Saturday'],
        'sun' => ['fa' => 'یکشنبه', 'en' => 'Sunday'],
        'mon' => ['fa' => 'دوشنبه', 'en' => 'Monday'],
        'tue' => ['fa' => 'سه‌شنبه', 'en' => 'Tuesday'],
        'wed' => ['fa' => 'چهارشنبه', 'en' => 'Wednesday'],
        'thu' => ['fa' => 'پنج‌شنبه', 'en' => 'Thursday'],
        'fri' => ['fa' => 'جمعه', 'en' => 'Friday'],
    ];

    $hourOptions = [];
    for ($h = 7; $h <= 23; $h++) {
        $hourOptions[] = sprintf('%02d:00', $h);
        if ($h < 23) {
            $hourOptions[] = sprintf('%02d:30', $h);
        }
    }

    $calDays = [];
    for ($i = 0; $i < 14; $i++) {
        $d = now()->addDays($i);
        $calDays[] = [
            'date' => $d->format('Y-m-d'),
            'dayName' => $i === 0 ? ($isRtl ? 'امروز' : 'Today') : ($i === 1 ? ($isRtl ? 'فردا' : 'Tomorrow') : $d->format('D')),
            'dayNum' => $d->format('d'),
            'month' => $d->format('M'),
        ];
    }
@endphp

<div class="card pad space-y-5" style="max-width:100%;min-width:0;overflow:hidden;">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="big">{{ $isRtl ? 'برنامه کاری هفتگی' : 'Weekly Working Schedule' }}</h3>
            <p class="mute sm" style="margin-top:2px">
                {{ $isRtl ? 'مشخص کنید در چه روزهایی فعال هستید و از چه ساعتی تا چه ساعتی پذیرش دارید.' : 'Choose which days of the week you work and your start and end hours for each day.' }}
            </p>
        </div>
        <button type="button" onclick="copyFirstDayToAll()" class="btn ghost s tap">
            {{ $isRtl ? 'اعمال ساعت شنبه برای کل هفته' : 'Copy Saturday Hours to All Days' }}
        </button>
    </div>

    <form method="POST" action="{{ $scheduleAction }}" class="space-y-3">
        @csrf
        <div class="space-y-2.5">
            @foreach($weekDays as $dayKey => $labels)
                @php
                    $cfg = $weeklySchedule[$dayKey] ?? ['enabled' => true, 'start' => '09:00', 'end' => '21:00'];
                    $isOn = (bool) ($cfg['enabled'] ?? true);
                @endphp
                <div class="row" data-sched-row="{{ $dayKey }}" style="flex-wrap:wrap;gap:12px;margin-bottom:0;opacity:{{ $isOn ? '1' : '.6' }}">
                    <label style="display:inline-flex;align-items:center;gap:10px;min-width:135px;cursor:pointer" class="grow sm:grow-0">
                        <input type="checkbox"
                               name="schedule[{{ $dayKey }}][enabled]"
                               value="1"
                               data-sched-toggle="{{ $dayKey }}"
                               onchange="toggleScheduleDay('{{ $dayKey }}', this.checked)"
                               style="width:18px;height:18px;accent-color:var(--acc)"
                               @checked($isOn)>
                        <span class="b">{{ $isRtl ? $labels['fa'] : $labels['en'] }}</span>
                        <span class="tag {{ $isOn ? 'ok' : '' }}" data-sched-badge="{{ $dayKey }}" style="font-size:11px;padding:2px 8px">
                            {{ $isOn ? ($isRtl ? 'فعال' : 'Open') : ($isRtl ? 'تعطیل' : 'Closed') }}
                        </span>
                    </label>

                    <div class="flex flex-wrap items-center gap-2 grow justify-end" data-sched-times="{{ $dayKey }}" style="{{ $isOn ? '' : 'pointer-events:none;opacity:.45' }}">
                        <span class="mute sm">{{ $isRtl ? 'از' : 'From' }}</span>
                        <select name="schedule[{{ $dayKey }}][start]" data-sched-start="{{ $dayKey }}" class="inp" style="width:auto;min-width:104px;padding:8px 34px 8px 12px">
                            @foreach($hourOptions as $t)
                                <option value="{{ $t }}" @selected(($cfg['start'] ?? '09:00') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                        <span class="mute sm">{{ $isRtl ? 'تا' : 'To' }}</span>
                        <select name="schedule[{{ $dayKey }}][end]" data-sched-end="{{ $dayKey }}" class="inp" style="width:auto;min-width:104px;padding:8px 34px 8px 12px">
                            @foreach($hourOptions as $t)
                                <option value="{{ $t }}" @selected(($cfg['end'] ?? '21:00') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="btn s tap">
                {{ $isRtl ? 'ذخیره برنامه کاری' : 'Save Working Schedule' }}
            </button>
        </div>
    </form>

    <!-- Optional Specific-Date Exception / Break (Wrapped Grid Inside Card Frame — Never Overflows) -->
    <div class="hr"></div>
    <details {{ $timeBlocks->isNotEmpty() ? 'open' : '' }}>
        <summary style="cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:10px;list-style:none">
            <div>
                <span class="b sm">{{ $isRtl ? 'ثبت مرخصی یا استراحت در تاریخ خاص (اختیاری)' : 'Specific Date Break or Holiday (Optional)' }}</span>
                <div class="mute" style="font-size:12px">{{ $isRtl ? 'اگر در یک روز مشخص ساعاتی حضور ندارید اینجا ثبت کنید.' : 'Add a one-off break or holiday on a specific date.' }}</div>
            </div>
            <span class="btn ghost s">{{ $isRtl ? '+ افزودن استثنا' : '+ Add Exception' }}</span>
        </summary>

        <form method="POST" action="{{ $storeRoute }}" id="visualBlockForm" class="space-y-4" style="margin-top:16px">
            @csrf
            <input type="hidden" name="starts_at" id="vb_starts_at" required>
            <input type="hidden" name="ends_at" id="vb_ends_at" required>

            <div>
                <div class="b sm" style="margin-bottom:8px">{{ $isRtl ? '۱. انتخاب روز:' : '1. Pick a day:' }}</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(68px,1fr));gap:8px;max-width:100%;">
                    @foreach($calDays as $idx => $cd)
                        <button type="button" data-cal-day="{{ $cd['date'] }}" onclick="selectBlockDay('{{ $cd['date'] }}')"
                                class="dchip tap {{ $idx === 0 ? 'on' : '' }}" style="width:100%;min-width:0;">
                            {{ $cd['dayName'] }}
                            <b>{{ $cd['dayNum'] }}</b>
                            <span style="font-size:10px;opacity:.75">{{ $cd['month'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="l">{{ $isRtl ? '۲. از ساعت' : '2. Start Time' }}</label>
                    <select id="vb_start_time" onchange="syncBlockDatetimes()" class="inp">
                        @foreach($hourOptions as $t)
                            <option value="{{ $t }}" @selected($t === '13:00')>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="l">{{ $isRtl ? '۳. تا ساعت' : '3. End Time' }}</label>
                    <select id="vb_end_time" onchange="syncBlockDatetimes()" class="inp">
                        @foreach($hourOptions as $t)
                            <option value="{{ $t }}" @selected($t === '15:00')>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="l">{{ __('app.block_reason_label') }}</label>
                    <input type="text" name="reason" placeholder="{{ __('app.block_reason_placeholder') }}" class="inp">
                </div>
                <div>
                    <button type="submit" class="btn block s">{{ $isRtl ? 'ثبت مرخصی' : 'Save Break' }}</button>
                </div>
            </div>
        </form>

        @if($timeBlocks->isNotEmpty())
            <div class="space-y-2.5" style="margin-top:14px">
                @foreach($timeBlocks as $block)
                    <div class="row" style="flex-wrap:wrap;margin-bottom:0">
                        <div class="grow sm">
                            <span class="b" dir="ltr">{{ $block->starts_at->format('Y-m-d H:i') }} → {{ $block->ends_at->format('H:i') }}</span>
                            @if($block->reason)
                                <span class="mute"> • {{ $block->reason }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route($deleteRouteName, $block) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn ghost s" style="color:var(--bad);border-color:rgba(232,131,127,.4)">
                                {{ __('app.delete_label') }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </details>
</div>

<script>
(function () {
    var isRtlLocale = @json($isRtl);
    var selectedDate = @json($calDays[0]['date']);

    window.toggleScheduleDay = function (dayKey, enabled) {
        var row = document.querySelector('[data-sched-row="' + dayKey + '"]');
        var times = document.querySelector('[data-sched-times="' + dayKey + '"]');
        var badge = document.querySelector('[data-sched-badge="' + dayKey + '"]');
        if (row) row.style.opacity = enabled ? '1' : '.6';
        if (times) {
            times.style.pointerEvents = enabled ? '' : 'none';
            times.style.opacity = enabled ? '1' : '.45';
        }
        if (badge) {
            badge.classList.toggle('ok', enabled);
            badge.textContent = enabled ? (isRtlLocale ? 'فعال' : 'Open') : (isRtlLocale ? 'تعطیل' : 'Closed');
        }
    };

    window.copyFirstDayToAll = function () {
        var satStart = document.querySelector('[data-sched-start="sat"]');
        var satEnd = document.querySelector('[data-sched-end="sat"]');
        if (!satStart || !satEnd) return;
        ['sun', 'mon', 'tue', 'wed', 'thu', 'fri'].forEach(function (d) {
            var s = document.querySelector('[data-sched-start="' + d + '"]');
            var e = document.querySelector('[data-sched-end="' + d + '"]');
            if (s) s.value = satStart.value;
            if (e) e.value = satEnd.value;
        });
    };

    window.syncBlockDatetimes = function () {
        var st = document.getElementById('vb_start_time');
        var en = document.getElementById('vb_end_time');
        var hStart = document.getElementById('vb_starts_at');
        var hEnd = document.getElementById('vb_ends_at');
        if (!st || !en || !hStart || !hEnd) return;
        if (en.value <= st.value) {
            var nextIdx = Math.min(en.options.length - 1, st.selectedIndex + 2);
            en.selectedIndex = nextIdx;
        }
        hStart.value = selectedDate + ' ' + st.value + ':00';
        hEnd.value = selectedDate + ' ' + en.value + ':00';
    };

    window.selectBlockDay = function (dateStr) {
        selectedDate = dateStr;
        document.querySelectorAll('[data-cal-day]').forEach(function (b) {
            b.classList.toggle('on', b.dataset.calDay === dateStr);
        });
        window.syncBlockDatetimes();
    };

    window.syncBlockDatetimes();
})();
</script>
