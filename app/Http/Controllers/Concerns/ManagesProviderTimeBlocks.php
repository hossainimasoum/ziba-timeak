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
