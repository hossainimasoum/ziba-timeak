@props(['services', 'storeRoute', 'updateRouteName', 'deleteRouteName'])

<div class="space-y-6">
    <!-- Add New Service Form -->
    <div class="rounded-[3px] border border-black/15 bg-white p-6">
        <h3 class="text-base font-light text-[#0D0D0D] mb-4">{{ __('app.add_service') }}</h3>
        <form method="POST" action="{{ $storeRoute }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="name_en" required placeholder="{{ __('app.name_en') }}" class="vand-input px-3 py-2 text-sm">
            <input type="text" name="name_fa" required placeholder="{{ __('app.name_fa') }}" dir="rtl" class="vand-input px-3 py-2 text-sm">
            <input type="number" name="duration_minutes" value="45" min="10" required placeholder="{{ __('app.duration_label') }}" class="vand-input px-3 py-2 text-sm">
            <input type="number" name="price" step="0.01" min="0" required placeholder="{{ __('app.price_label') }}" class="vand-input px-3 py-2 text-sm">
            <input type="number" name="deposit_amount" step="0.01" min="0" required placeholder="{{ __('app.deposit_label') }}" class="vand-input px-3 py-2 text-sm">
            <input type="text" name="description_en" placeholder="{{ __('app.description_en') }}" class="vand-input px-3 py-2 text-sm">
            <input type="text" name="description_fa" placeholder="{{ __('app.description_fa') }}" dir="rtl" class="vand-input px-3 py-2 text-sm">
            <div class="flex items-center justify-between gap-3">
                <label class="inline-flex items-center gap-1.5 text-xs text-[#555555]">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded-[3px] border-black/25 bg-white">
                    <span>{{ __('app.active_label') }}</span>
                </label>
                <button type="submit" class="rounded-[3px] bg-[#0D0D0D] px-4 py-2 text-xs font-normal text-white hover:bg-[#444444] transition">
                    {{ __('app.save_service') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Services -->
    <div class="rounded-[3px] border border-black/15 bg-white p-6 space-y-4">
        @forelse($services as $service)
            <div class="rounded-[3px] border border-black/10 bg-[#FAFAFA] p-4">
                <form method="POST" action="{{ route($updateRouteName, $service) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-center">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name_en" value="{{ $service->name_en }}" required class="vand-input px-3 py-2 text-xs">
                    <input type="text" name="name_fa" value="{{ $service->name_fa }}" required dir="rtl" class="vand-input px-3 py-2 text-xs">
                    <input type="number" name="duration_minutes" value="{{ $service->duration_minutes }}" min="10" required class="vand-input px-3 py-2 text-xs">
                    <input type="number" name="price" step="0.01" value="{{ $service->price }}" min="0" required class="vand-input px-3 py-2 text-xs">
                    <input type="number" name="deposit_amount" step="0.01" value="{{ $service->deposit_amount }}" min="0" required class="vand-input px-3 py-2 text-xs">
                    <div class="flex items-center justify-end gap-2">
                        <label class="inline-flex items-center gap-1 text-xs text-[#555555]">
                            <input type="checkbox" name="is_active" value="1" @checked($service->is_active)>
                            <span>{{ __('app.active_label') }}</span>
                        </label>
                        <button type="submit" class="rounded-[3px] bg-[#0D0D0D] px-3 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">
                            {{ __('app.save_service') }}
                        </button>
                    </div>
                </form>
                <form method="POST" action="{{ route($deleteRouteName, $service) }}" class="mt-2 text-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] text-[#666666] hover:text-[#0D0D0D] hover:underline">
                        {{ __('app.delete_label') }}
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-[#666666]">{{ __('app.no_providers_found') }}</p>
        @endforelse
    </div>
</div>
