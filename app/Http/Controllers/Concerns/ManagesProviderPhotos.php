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

        if (! $request->filled('title')) {
            $fallbackTitle = trim((string) ($request->input('caption_fa') ?: $request->input('caption_en') ?: ''));
            if ($fallbackTitle !== '') {
                $request->merge(['title' => $fallbackTitle]);
            }
        }

        $validated = $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:15360'],
            'title' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $path = $request->file('photo')->store('provider_photos', 'local');
        $title = $validated['title'] ?? null;

        $provider->photos()->create([
            'path' => $path,
            'caption_en' => $title,
            'caption_fa' => $title,
            'description' => $validated['description'] ?? null,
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
