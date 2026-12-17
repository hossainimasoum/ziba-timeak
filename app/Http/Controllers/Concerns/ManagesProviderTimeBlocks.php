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

    public const WEEKDAY_KEYS = ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'];

    public function saveWorkSchedule(Request $request): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);

        $daysInput = (array) $request->input('days', []);
        $schedule = [];
        $firstOpenRange = null;

        foreach (self::WEEKDAY_KEYS as $dayKey) {
            $row = (array) ($daysInput[$dayKey] ?? []);
            $isOpen = ! empty($row['open']);
            $start = preg_match('/^\d{2}:\d{2}$/', (string) ($row['start'] ?? '')) ? (string) $row['start'] : '09:00';
            $end = preg_match('/^\d{2}:\d{2}$/', (string) ($row['end'] ?? '')) ? (string) $row['end'] : '21:00';

            if ($end <= $start) {
                $end = '21:00';
                if ($end <= $start) {
                    $start = '09:00';
                }
            }

            $schedule[$dayKey] = [
                'open' => $isOpen,
                'start' => $start,
                'end' => $end,
            ];

            if ($isOpen && $firstOpenRange === null) {
                $firstOpenRange = "{$start} - {$end}";
            }
        }

        $updates = ['working_schedule' => $schedule];
        if ($provider instanceof Salon && $firstOpenRange !== null) {
            $updates['opening_hours'] = $firstOpenRange;
        }

        $provider->update($updates);

        return back()->with('success', app()->getLocale() === 'fa'
            ? 'برنامه کاری هفتگی با موفقیت ذخیره شد.'
            : 'Weekly work schedule saved successfully.');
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
