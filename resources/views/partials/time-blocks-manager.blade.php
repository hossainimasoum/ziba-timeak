@php
    $isRtl = app()->getLocale() === 'fa';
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
    $hourOptions = [];
    for ($h = 8; $h <= 22; $h++) {
        $hourOptions[] = sprintf('%02d:00', $h);
        if ($h < 22) {
            $hourOptions[] = sprintf('%02d:30', $h);
        }
    }
@endphp

<div class="card pad space-y-5">
    <div>
        <h3 class="big">{{ __('app.time_blocks_title') }}</h3>
        <p class="mute sm" style="margin-top:2px">{{ __('app.time_blocks_hint') }}</p>
    </div>

    <!-- Interactive Visual Calendar Day Picker + Clickable Time Dropdowns (No manual datetime typing) -->
    <form method="POST" action="{{ $storeRoute }}" id="visualBlockForm" class="space-y-4">
        @csrf
        <input type="hidden" name="starts_at" id="vb_starts_at" required>
        <input type="hidden" name="ends_at" id="vb_ends_at" required>

        <div>
            <div class="b sm" style="margin-bottom:8px">{{ $isRtl ? '۱. روز مورد نظر را از تقویم انتخاب کنید:' : '1. Pick a day from the calendar:' }}</div>
            <div class="hs" style="padding-bottom:8px;">
                @foreach($calDays as $idx => $cd)
                    <button type="button" data-cal-day="{{ $cd['date'] }}" onclick="selectBlockDay('{{ $cd['date'] }}', this)"
                            class="dchip tap {{ $idx === 0 ? 'on' : '' }}" style="width:74px;">
                        {{ $cd['dayName'] }}
                        <b>{{ $cd['dayNum'] }}</b>
                        <span style="font-size:10px;opacity:.75">{{ $cd['month'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="l">{{ $isRtl ? '۲. ساعت شروع' : '2. Start Time' }}</label>
                <select id="vb_start_time" onchange="syncBlockDatetimes()" class="inp">
                    @foreach($hourOptions as $t)
                        <option value="{{ $t }}" @selected($t === '13:00')>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="l">{{ $isRtl ? '۳. ساعت پایان' : '3. End Time' }}</label>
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
                <button type="submit" class="btn block s">{{ __('app.add_time_block_btn') }}</button>
            </div>
        </div>

        <!-- Quick Preset Buttons (Full Day Off / Lunch Break) -->
        <div class="chips">
            <button type="button" onclick="applyBlockPreset('09:00','21:00')" class="chp tap">{{ $isRtl ? 'تعطیلی کل روز (۰۹:۰۰ تا ۲۱:۰۰)' : 'Full Day Off (09:00 – 21:00)' }}</button>
            <button type="button" onclick="applyBlockPreset('13:00','14:30')" class="chp tap">{{ $isRtl ? 'استراحت ناهار (۱۳:۰۰ تا ۱۴:۳۰)' : 'Lunch Break (13:00 – 14:30)' }}</button>
            <button type="button" onclick="applyBlockPreset('17:00','21:00')" class="chp tap">{{ $isRtl ? 'عصر غیرفعال (۱۷:۰۰ تا ۲۱:۰۰)' : 'Evening Off (17:00 – 21:00)' }}</button>
        </div>
    </form>

    @if($timeBlocks->isNotEmpty())
        <div class="hr"></div>
        <div class="space-y-2.5">
            @foreach($timeBlocks as $block)
                <div class="row" style="flex-wrap:wrap">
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
</div>

<script>
(function () {
    var selectedDate = @json($calDays[0]['date']);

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

    window.selectBlockDay = function (dateStr, btn) {
        selectedDate = dateStr;
        document.querySelectorAll('[data-cal-day]').forEach(function (b) {
            b.classList.toggle('on', b.dataset.calDay === dateStr);
        });
        window.syncBlockDatetimes();
    };

    window.applyBlockPreset = function (startT, endT) {
        var st = document.getElementById('vb_start_time');
        var en = document.getElementById('vb_end_time');
        if (st) st.value = startT;
        if (en) en.value = endT;
        window.syncBlockDatetimes();
    };

    window.syncBlockDatetimes();
})();
</script>
