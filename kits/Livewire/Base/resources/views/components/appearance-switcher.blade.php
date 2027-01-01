@php
    $options = [
        ['value' => 'light', 'icon' => 'sun', 'label' => __('Light')],
        ['value' => 'dark', 'icon' => 'moon', 'label' => __('Dark')],
        ['value' => 'system', 'icon' => 'computer-desktop', 'label' => __('System')],
    ];
@endphp

<div class="flex items-center justify-between px-2 py-1">
    <span class="text-sm font-medium text-zinc-800 dark:text-white">{{ __('Theme') }}</span>

    <div class="rounded-lg border border-zinc-200 p-0.5 dark:border-zinc-600">
        <flux:menu.radio.group x-data x-model="$flux.appearance" keep-open class="flex gap-0.5" :aria-label="__('Theme')">
            @foreach ($options as $option)
                <flux:menu.radio
                    :value="$option['value']"
                    :aria-label="$option['label']"
                    :title="$option['label']"
                    class="w-auto! cursor-pointer py-1! data-checked:bg-zinc-100 dark:data-checked:bg-zinc-600 [&>div:first-child]:hidden"
                >
                    <flux:icon :icon="$option['icon']" variant="micro" class="size-3.5" />
                </flux:menu.radio>
            @endforeach
        </flux:menu.radio.group>
    </div>
</div>
