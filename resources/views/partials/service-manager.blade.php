@props(['services', 'storeRoute', 'updateRouteName', 'deleteRouteName'])

<div class="space-y-6">
    <div class="v-card p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h3 class="text-base font-light v-text">{{ __('app.add_service') }}</h3>
            <span class="rounded-[3px] border v-border v-surface-band px-3 py-1 text-xs v-text-secondary">
                {{ __('app.currency_rate_notice') }}
            </span>
        </div>

        <form method="POST" action="{{ $storeRoute }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf
            <div class="sm:col-span-2">
                <label class="l" style="margin-top:0">{{ __('app.service_name_label') }}</label>
                <input type="text" name="name" required placeholder="{{ __('app.service_name_placeholder') }}" class="vand-input px-3 py-2 text-sm">
            </div>
            <div>
                <label class="l" style="margin-top:0">{{ __('app.duration_label') }}</label>
                <input type="number" name="duration_minutes" value="45" min="10" required placeholder="{{ __('app.duration_label') }}" class="vand-input px-3 py-2 text-sm">
            </div>
            <div>
                <label class="l" style="margin-top:0">{{ __('app.price_in_toman') }}</label>
                <input type="number" name="price" step="1" min="0" required placeholder="{{ __('app.price_in_toman') }}" class="vand-input px-3 py-2 text-sm">
            </div>
            <div>
                <label class="l" style="margin-top:0">{{ __('app.deposit_in_toman') }}</label>
                <input type="number" name="deposit_amount" step="1" min="0" required placeholder="{{ __('app.deposit_in_toman') }}" class="vand-input px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="l" style="margin-top:0">{{ __('app.service_description_label') }}</label>
                <input type="text" name="description" placeholder="{{ __('app.service_description_placeholder') }}" class="vand-input px-3 py-2 text-sm">
            </div>
            <div class="flex items-end justify-between gap-3 pb-1">
                <label class="inline-flex items-center gap-1.5 text-xs v-muted">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded-[3px] border v-border-strong">
                    <span>{{ __('app.active_label') }}</span>
                </label>
                <button type="submit" class="v-btn-primary px-4 py-2 text-xs font-normal">
                    {{ __('app.save_service') }}
                </button>
            </div>
        </form>
    </div>

    <div class="v-card p-6 space-y-4">
        @forelse($services as $service)
            <div class="rounded-[3px] border v-border v-surface-alt p-4">
                <form method="POST" action="{{ route($updateRouteName, $service) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-start">
                    @csrf
                    @method('PUT')
                    <div class="lg:col-span-2 space-y-2">
                        <input type="text" name="name" value="{{ $service->displayName() }}" required placeholder="{{ __('app.service_name_label') }}" class="vand-input px-3 py-2 text-xs">
                        <input type="text" name="description" value="{{ $service->displayDescription() }}" placeholder="{{ __('app.service_description_placeholder') }}" class="vand-input px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <input type="number" name="duration_minutes" value="{{ $service->duration_minutes }}" min="10" required class="vand-input px-3 py-2 text-xs" title="{{ __('app.duration_label') }}">
                        <span class="block text-[10px] v-muted mt-0.5">{{ __('app.duration_mins', ['mins' => $service->duration_minutes]) }}</span>
                    </div>
                    <div>
                        <input type="number" name="price" step="1" value="{{ (float) $service->price }}" min="0" required class="w-full vand-input px-3 py-2 text-xs" title="{{ __('app.price_in_toman') }}">
                        <span class="block text-[10px] v-muted mt-0.5">{{ number_format((float) $service->price) }} {{ __('app.currency') }}</span>
                    </div>
                    <div>
                        <input type="number" name="deposit_amount" step="1" value="{{ (float) $service->deposit_amount }}" min="0" required class="w-full vand-input px-3 py-2 text-xs" title="{{ __('app.deposit_in_toman') }}">
                        <span class="block text-[10px] v-muted mt-0.5">{{ number_format((float) $service->deposit_amount) }} {{ __('app.currency') }}</span>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-1">
                        <label class="inline-flex items-center gap-1 text-xs v-muted">
                            <input type="checkbox" name="is_active" value="1" @checked($service->is_active)>
                            <span>{{ __('app.active_label') }}</span>
                        </label>
                        <button type="submit" class="v-btn-primary px-3 py-1.5 text-xs font-normal">
                            {{ __('app.save_service') }}
                        </button>
                    </div>
                </form>
                <form method="POST" action="{{ route($deleteRouteName, $service) }}" class="mt-2 text-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] v-muted hover:underline">
                        {{ __('app.delete_label') }}
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm v-muted">{{ __('app.no_providers_found') }}</p>
        @endforelse
    </div>
</div>
