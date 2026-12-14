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
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:150'],
            'name_fa' => ['required', 'string', 'max:150'],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_fa' => ['nullable', 'string', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'price' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0', 'lte:price'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
