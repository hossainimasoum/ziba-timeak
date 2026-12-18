<?php

namespace App\Http\Controllers\Concerns;

use App\Models\MobileStylist;
use App\Models\ProviderTimeBlock;
use App\Models\Salon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait ManagesProviderTimeBlocks
{
    abstract protected function ownedProvider(Request $request): Salon|MobileStylist|null;

    public function saveWorkingSchedule(Request $request): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);

        $days = ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'];
        $input = (array) $request->input('schedule', []);
        $schedule = [];
        $firstActiveRange = null;

        foreach ($days as $d) {
            $row = (array) ($input[$d] ?? []);
            $enabled = ! empty($row['enabled']);
            $start = preg_match('/^\d{2}:\d{2}$/', (string) ($row['start'] ?? '')) ? (string) $row['start'] : '09:00';
            $end = preg_match('/^\d{2}:\d{2}$/', (string) ($row['end'] ?? '')) ? (string) $row['end'] : '21:00';
            if ($end <= $start) {
                $end = '21:00';
                if ($end <= $start) {
                    $start = '09:00';
                }
            }
            $schedule[$d] = [
                'enabled' => $enabled,
                'start' => $start,
                'end' => $end,
            ];
            if ($enabled && $firstActiveRange === null) {
                $firstActiveRange = "{$start} - {$end}";
            }
        }

        $updates = ['working_schedule' => $schedule];
        if ($provider instanceof Salon && $firstActiveRange !== null) {
            $updates['opening_hours'] = $firstActiveRange;
        }

        $provider->update($updates);

        return back()->with('success', app()->getLocale() === 'fa' ? 'برنامه کاری هفتگی با موفقیت ذخیره شد.' : 'Weekly working schedule saved successfully.');
    }

    public function storeTimeBlock(Request $request): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);

        $validated = $request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'reason' => ['nullable', 'string', 'max:150'],
        ]);

        $provider->timeBlocks()->create($validated);

        return back()->with('success', __('app.time_block_saved'));
    }

    public function deleteTimeBlock(Request $request, ProviderTimeBlock $block): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);
        abort_unless(
            $block->blockable_type === $provider::class && (int) $block->blockable_id === (int) $provider->id,
            403
        );

        $block->delete();

        return back()->with('success', __('app.time_block_deleted'));
    }
}
