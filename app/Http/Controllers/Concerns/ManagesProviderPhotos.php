<?php

namespace App\Http\Controllers\Concerns;

use App\Models\MobileStylist;
use App\Models\ProviderPhoto;
use App\Models\Salon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ManagesProviderPhotos
{
    abstract protected function ownedProvider(Request $request): Salon|MobileStylist|null;

    public function storePhoto(Request $request): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);

        if ($provider->photos()->count() >= 6) {
            return back()->with('error', __('app.gallery_limit_reached'));
        }

        $validated = $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:15360'],
            'caption_en' => ['nullable', 'string', 'max:150'],
            'caption_fa' => ['nullable', 'string', 'max:150'],
        ]);

        $path = $request->file('photo')->store('provider_photos', 'local');

        $provider->photos()->create([
            'path' => $path,
            'caption_en' => $validated['caption_en'] ?? null,
            'caption_fa' => $validated['caption_fa'] ?? null,
            'sort_order' => $provider->photos()->count() + 1,
        ]);

        return back()->with('success', __('app.photo_uploaded_success'));
    }

    public function deletePhoto(Request $request, ProviderPhoto $photo): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);
        abort_unless(
            $photo->photoable_type === $provider::class && (int) $photo->photoable_id === (int) $provider->id,
            403
        );

        Storage::disk('local')->delete($photo->path);
        $photo->delete();

        return back()->with('success', __('app.photo_deleted_success'));
    }
}
