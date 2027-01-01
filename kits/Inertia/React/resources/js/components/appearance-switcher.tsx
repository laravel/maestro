import type { LucideIcon } from 'lucide-react';
import { Monitor, Moon, Sun } from 'lucide-react';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import type { Appearance } from '@/hooks/use-appearance';
import { useAppearance } from '@/hooks/use-appearance';
import { cn } from '@/lib/utils';

const options: { value: Appearance; icon: LucideIcon; label: string }[] = [
    { value: 'light', icon: Sun, label: 'Light' },
    { value: 'dark', icon: Moon, label: 'Dark' },
    { value: 'system', icon: Monitor, label: 'System' },
];

export function AppearanceSwitcher() {
    const { appearance, updateAppearance } = useAppearance();

    const handleSelect = (event: Event, value: Appearance) => {
        // Keep the menu open so the new theme can be previewed...
        event.preventDefault();
        updateAppearance(value);
    };

    return (
        <div className="flex items-center justify-between px-2 py-1 text-sm">
            <span>Theme</span>
            <div
                role="group"
                aria-label="Theme"
                className="flex gap-0.5 rounded-md border p-0.5"
            >
                {options.map(({ value, icon: Icon, label }) => (
                    <DropdownMenuItem
                        key={value}
                        role="menuitemradio"
                        aria-checked={appearance === value}
                        aria-label={label}
                        title={label}
                        className={cn(
                            'cursor-pointer px-2 py-1',
                            appearance === value && 'bg-accent',
                        )}
                        onSelect={(event) => handleSelect(event, value)}
                    >
                        <Icon className="size-3.5" />
                    </DropdownMenuItem>
                ))}
            </div>
        </div>
    );
}
