<script setup lang="ts">
import { Monitor, Moon, Sun } from '@lucide/vue';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/composables/useAppearance';
import type { Appearance } from '@/types';

const { appearance, updateAppearance } = useAppearance();

const options = [
    { value: 'light', Icon: Sun, label: 'Light' },
    { value: 'dark', Icon: Moon, label: 'Dark' },
    { value: 'system', Icon: Monitor, label: 'System' },
] as const;

const handleSelect = (event: Event, value: Appearance) => {
    // Keep the menu open so the new theme can be previewed...
    event.preventDefault();
    updateAppearance(value);
};
</script>

<template>
    <div class="flex items-center justify-between px-2 py-1 text-sm">
        <span>Theme</span>
        <div
            role="group"
            aria-label="Theme"
            class="flex gap-0.5 rounded-md border p-0.5"
        >
            <DropdownMenuItem
                v-for="{ value, Icon, label } in options"
                :key="value"
                role="menuitemradio"
                :aria-checked="appearance === value"
                :aria-label="label"
                :title="label"
                :class="[
                    'cursor-pointer px-2 py-1',
                    appearance === value && 'bg-accent',
                ]"
                @select="handleSelect($event, value)"
            >
                <component :is="Icon" class="size-3.5" />
            </DropdownMenuItem>
        </div>
    </div>
</template>
