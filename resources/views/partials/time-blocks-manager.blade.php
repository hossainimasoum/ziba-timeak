@php
    $isRtl = app()->getLocale() === 'fa';
    $activeProvider = $provider ?? (auth()->user()?->salon ?? auth()->user()?->mobileStylist);
    $savedSchedule = is_array($activeProvider?->working_schedule) ? $activeProvider->working_schedule : [];

    $weekdays = [
        'sat' => $isRtl ? 'شنبه' : 'Saturday',
        'sun' => $isRtl ? 'یکشنبه' : 'Sunday',
        'mon' => $isRtl ? 'دوشنبه' : 'Monday',
        'tue' => $isRtl ? 'سه‌شنبه' : 'Tuesday',
        'wed' => $isRtl ? 'چهارشنبه' : 'Wednesday',
        'thu' => $isRtl ? 'پنج‌شنبه' : 'Thursday',
        'fri' => $isRtl ? 'جمعه' : 'Friday',
    ];

    $hourOptions = [];
    for ($h = 8; $h <= 22; $h++) {
        $hourOptions[] = sprintf('%02d:00', $h);
        if ($h < 22) {
            $hourOptions[] = sprintf('%02d:30', $h);
        }
    }

    $calDays = [];
    for ($i = 0; $i < 10; $i++) {
        $d = now()->addDays($i);
        $calDays[] = [
            'date' => $d->format('Y-m-d'),
            'dayName' => $i === 0 ? ($isRtl ? 'امروز' : 'Today') : ($i === 1 ? ($isRtl ? 'فردا' : 'Tomorrow') : $d->format('D')),
            'dayNum' => $d->format('d'),
            'month' => $d->format('M'),
        ];
    }
@endphp

<div class="card pad space-y-5" style="overflow:hidden;max-width:100%">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:12px">
        <div>
            <h3 class="big">{{ $isRtl ? 'برنامه کاری هفتگی' : 'Weekly Work Schedule' }}</h3>
            <p class="mute sm" style="margin-top:2px">
                {{ $isRtl ? 'مشخص کنید چه روزهایی از هفته و از چه ساعتی تا چه ساعتی کار می‌کنید.' : 'Select your active working days and set your start and end hours for each day.' }}
            </p>
        </div>
        <div class="chips">
            <button type="button" onclick="applyAllScheduleHours('09:00','21:00')" class="chp tap" style="font-size:12px;padding:6px 13px">
                {{ $isRtl ? 'همه روزها ۰۹:۰۰ تا ۲۱:۰۰' : 'All 09:00 – 21:00' }}
            </button>
            <button type="button" onclick="applyAllScheduleHours('10:00','20:00')" class="chp tap" style="font-size:12px;padding:6px 13px">
                {{ $isRtl ? 'همه روزها ۱۰:۰۰ تا ۲۰:۰۰' : 'All 10:00 – 20:00' }}
            </button>
        </div>
    </div>

    <form method="POST" action="{{ $scheduleRoute }}" class="space-y-3">
        @csrf
        <div class="space-y-2.5">
            @foreach($weekdays as $dayKey => $dayLabel)
                @php
                    $dayCfg = $savedSchedule[$dayKey] ?? [
                        'open' => $dayKey !== 'fri',
                        'start' => '09:00',
                        'end' => '21:00',
                    ];
                    $isOpen = ! empty($dayCfg['open']);
                    $stVal = $dayCfg['start'] ?? '09:00';
                    $enVal = $dayCfg['end'] ?? '21:00';
                @endphp
                <div class="row" data-sched-row="{{ $dayKey }}" style="flex-wrap:wrap;gap:12px;margin-bottom:0;background:var(--bg)">
                    <label style="display:inline-flex;align-items:center;gap:10px;min-width:145px;cursor:pointer" class="grow sm:grow-0">
                        <input type="checkbox"
                               name="days[{{ $dayKey }}][open]"
                               value="1"
                               @checked($isOpen)
                               onchange="toggleScheduleDayRow('{{ $dayKey }}', this.checked)"
                               style="width:18px;height:18px;accent-color:var(--acc)">
                        <span class="b">{{ $dayLabel }}</span>
                        <span data-sched-badge="{{ $dayKey }}" class="tag {{ $isOpen ? 'ok' : 'bad' }}" style="font-size:11px">
                            {{ $isOpen ? ($isRtl ? 'فعال' : 'Open') : ($isRtl ? 'تعطیل' : 'Closed') }}
                        </span>
                    </label>

                    <div data-sched-hours="{{ $dayKey }}"
                         style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-inline-start:auto;opacity:{{ $isOpen ? '1' : '.4' }};pointer-events:{{ $isOpen ? 'auto' : 'none' }}">
                        <div style="display:inline-flex;align-items:center;gap:7px">
                            <span class="mute sm">{{ $isRtl ? 'از' : 'From' }}</span>
                            <select name="days[{{ $dayKey }}][start]" data-sched-start class="inp" style="width:112px;padding:8px 12px;padding-inline-end:32px" dir="ltr">
                                @foreach($hourOptions as $t)
                                    <option value="{{ $t }}" @selected($stVal === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display:inline-flex;align-items:center;gap:7px">
                            <span class="mute sm">{{ $isRtl ? 'تا' : 'To' }}</span>
                            <select name="days[{{ $dayKey }}][end]" data-sched-end class="inp" style="width:112px;padding:8px 12px;padding-inline-end:32px" dir="ltr">
                                @foreach($hourOptions as $t)
                                    <option value="{{ $t }}" @selected($enVal === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="display:flex;justify-content:flex-end;padding-top:6px">
            <button type="submit" class="btn s tap">{{ $isRtl ? 'ذخیره برنامه کاری' : 'Save Work Schedule' }}</button>
        </div>
    </form>

    <!-- Optional Specific-Date Time Off / Break (Wrapped cleanly inside card frame — zero overflow) -->
    <div class="hr"></div>
    <details {{ $timeBlocks->isNotEmpty() ? 'open' : '' }}>
        <summary style="cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:10px;list-style:none">
            <span class="b sm">{{ $isRtl ? 'مرخصی یا استراحت در تاریخ خاص (اختیاری)' : 'Specific Date Break / Time Off (Optional)' }}</span>
            <span class="tag">{{ $timeBlocks->count() }}</span>
        </summary>

        <form method="POST" action="{{ $storeRoute }}" id="visualBlockForm" class="space-y-4" style="margin-top:14px">
            @csrf
            <input type="hidden" name="starts_at" id="vb_starts_at" required>
            <input type="hidden" name="ends_at" id="vb_ends_at" required>

            <div>
                <div class="mute sm" style="margin-bottom:8px">{{ $isRtl ? 'انتخاب تاریخ:' : 'Pick a date:' }}</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(68px,1fr));gap:8px;max-width:100%">
                    @foreach($calDays as $idx => $cd)
                        <button type="button" data-cal-day="{{ $cd['date'] }}" onclick="selectBlockDay('{{ $cd['date'] }}')"
                                class="dchip tap {{ $idx === 0 ? 'on' : '' }}" style="width:100%">
                            {{ $cd['dayName'] }}
                            <b>{{ $cd['dayNum'] }}</b>
                            <span style="font-size:10px;opacity:.75">{{ $cd['month'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="l">{{ $isRtl ? 'از ساعت' : 'Start Time' }}</label>
                    <select id="vb_start_time" onchange="syncBlockDatetimes()" class="inp" dir="ltr">
                        @foreach($hourOptions as $t)
                            <option value="{{ $t }}" @selected($t === '13:00')>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="l">{{ $isRtl ? 'تا ساعت' : 'End Time' }}</label>
                    <select id="vb_end_time" onchange="syncBlockDatetimes()" class="inp" dir="ltr">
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
                    <button type="submit" class="btn ghost block s">{{ $isRtl ? 'ثبت مرخصی' : 'Add Time Off' }}</button>
                </div>
            </div>
        </form>

        @if($timeBlocks->isNotEmpty())
            <div class="space-y-2" style="margin-top:14px">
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
    var openTxt = @json($isRtl ? 'فعال' : 'Open');
    var closedTxt = @json($isRtl ? 'تعطیل' : 'Closed');

    window.toggleScheduleDayRow = function (dayKey, isOpen) {
        var hoursBox = document.querySelector('[data-sched-hours="' + dayKey + '"]');
        var badge = document.querySelector('[data-sched-badge="' + dayKey + '"]');
        if (hoursBox) {
            hoursBox.style.opacity = isOpen ? '1' : '.4';
            hoursBox.style.pointerEvents = isOpen ? 'auto' : 'none';
        }
        if (badge) {
            badge.textContent = isOpen ? openTxt : closedTxt;
            badge.classList.toggle('ok', isOpen);
            badge.classList.toggle('bad', !isOpen);
        }
    };

    window.applyAllScheduleHours = function (startT, endT) {
        document.querySelectorAll('[data-sched-start]').forEach(function (s) { s.value = startT; });
        document.querySelectorAll('[data-sched-end]').forEach(function (s) { s.value = endT; });
    };

    var selectedDate = @json($calDays[0]['date']);

    window.syncBlockDatetimes = function () {
        var st = document.getElementById('vb_start_time');
        var en = document.getElementById('vb_end_time');
        var hStart = document.getElementById('vb_starts_at');
        var hEnd = document.getElementById('vb_ends_at');
        if (!st || !en || !hStart || !hEnd) return;
        if (en.value <= st.value) {
            en.selectedIndex = Math.min(en.options.length - 1, st.selectedIndex + 2);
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
