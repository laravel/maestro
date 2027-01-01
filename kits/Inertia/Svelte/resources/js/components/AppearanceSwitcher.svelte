<script lang="ts">
    import Monitor from '@lucide/svelte/icons/monitor';
    import Moon from '@lucide/svelte/icons/moon';
    import Sun from '@lucide/svelte/icons/sun';
    import { themeState } from '@/lib/theme.svelte';

    const { appearance, updateAppearance } = themeState();

    const options = [
        { value: 'light', Icon: Sun, label: 'Light' },
        { value: 'dark', Icon: Moon, label: 'Dark' },
        { value: 'system', Icon: Monitor, label: 'System' },
    ] as const;
</script>

<div class="flex items-center justify-between px-2 py-1 text-sm">
    <span>Theme</span>
    <div
        role="group"
        aria-label="Theme"
        class="flex gap-0.5 rounded-md border p-0.5"
    >
        {#each options as { value, Icon, label } (value)}
            <button
                type="button"
                role="menuitemradio"
                aria-checked={appearance.value === value}
                aria-label={label}
                title={label}
                onclick={() => updateAppearance(value)}
                class="cursor-pointer rounded-sm px-2 py-1 text-muted-foreground outline-none hover:bg-accent focus-visible:bg-accent {appearance.value ===
                value
                    ? 'bg-accent'
                    : ''}"
            >
                <Icon class="size-3.5" />
            </button>
        {/each}
    </div>
</div>
