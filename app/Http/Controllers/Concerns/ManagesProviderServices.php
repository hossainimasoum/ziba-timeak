<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Salon;
use App\Models\MobileStylist;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait ManagesProviderServices
{
    abstract protected function ownedProvider(Request $request): Salon|MobileStylist|null;

    public function storeService(Request $request): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);

        $data = $this->validateService($request);
        $provider->services()->create($data);

        return back()->with('success', __('app.service_saved_success'));
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);
        abort_unless(
            $service->serviceable_type === $provider::class && (int) $service->serviceable_id === (int) $provider->id,
            403
        );

        $data = $this->validateService($request);
        $service->update($data);

        return back()->with('success', __('app.service_saved_success'));
    }

    public function deleteService(Request $request, Service $service): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);
        abort_unless(
            $service->serviceable_type === $provider::class && (int) $service->serviceable_id === (int) $provider->id,
            403
        );

        $service->delete();

        return back()->with('success', __('app.service_deleted_success'));
    }

    private function validateService(Request $request): array
    {
        // Support single name/description (primary) and gracefully accept legacy name_fa/name_en payloads
        if (! $request->filled('name')) {
            $fallbackName = trim((string) ($request->input('name_fa') ?: $request->input('name_en') ?: ''));
            if ($fallbackName !== '') {
                $request->merge(['name' => $fallbackName]);
            }
        }
        if (! $request->has('description') && ($request->has('description_fa') || $request->has('description_en'))) {
            $fallbackDesc = trim((string) ($request->input('description_fa') ?: $request->input('description_en') ?: ''));
            $request->merge(['description' => $fallbackDesc !== '' ? $fallbackDesc : null]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'price' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0', 'lte:price'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['name_en'] = $validated['name'];
        $validated['name_fa'] = $validated['name'];
        $validated['description_en'] = $validated['description'] ?? null;
        $validated['description_fa'] = $validated['description'] ?? null;

        return $validated;
    }
}
