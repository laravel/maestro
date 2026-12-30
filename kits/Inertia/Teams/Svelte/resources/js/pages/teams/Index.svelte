<script module lang="ts">
    import { index } from '@/routes/teams';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Teams',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import LogOut from '@lucide/svelte/icons/log-out';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Plus from '@lucide/svelte/icons/plus';
    import AppHead from '@/components/AppHead.svelte';
    import CreateTeamModal from '@/components/CreateTeamModal.svelte';
    import Heading from '@/components/Heading.svelte';
    import LeaveTeamModal from '@/components/LeaveTeamModal.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Tooltip,
        TooltipContent,
        TooltipProvider,
        TooltipTrigger,
    } from '@/components/ui/tooltip';
    import { edit } from '@/routes/teams';
    import type { Team } from '@/types';

    let {
        teams,
    }: {
        teams: Team[];
    } = $props();

    let leaveTeamDialogOpen = $state(false);
    let teamLeaving = $state<Team | null>(null);

    const callClickHandler = (handler: unknown, event: MouseEvent) => {
        if (typeof handler === 'function') {
            handler(event);
        }
    };

    const handleCreateTeamClick = (
        props: Record<string, unknown>,
        event: MouseEvent,
    ) => {
        callClickHandler(props.onClick, event);
    };

    const openLeaveTeamDialog = (team: Team) => {
        teamLeaving = team;
        leaveTeamDialogOpen = true;
    };
</script>

<AppHead title="Teams" />

<h1 class="sr-only">Teams</h1>

<div class="flex flex-col space-y-6">
    <div class="flex items-center justify-between">
        <Heading
            variant="small"
            title="Teams"
            description="Manage your teams and team memberships"
        />

        <CreateTeamModal>
            {#snippet children(props)}
                <Button
                    onclick={(event) => handleCreateTeamClick(props, event)}
                    data-test="teams-new-team-button"
                >
                    <Plus class="h-4 w-4" /> New team
                </Button>
            {/snippet}
        </CreateTeamModal>
    </div>

    <div class="space-y-3">
        {#each teams as team (team.id)}
            <div
                class="flex items-center justify-between gap-4 rounded-lg border p-4"
                data-test="team-row"
            >
                <div class="flex items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium">{team.name}</span>

                            {#if team.isPersonal}
                                <Badge variant="secondary">Personal</Badge>
                            {/if}
                        </div>

                        <span class="text-sm text-muted-foreground">
                            {team.roleLabel}
                        </span>
                    </div>
                </div>

                <TooltipProvider delayDuration={0}>
                    <div class="flex items-center gap-2">
                        {#if !team.isPersonal && team.role !== 'owner'}
                            <Tooltip>
                                <TooltipTrigger>
                                    {#snippet child({ props })}
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            {...props}
                                            onclick={() =>
                                                openLeaveTeamDialog(team)
                                            }
                                            data-test="team-leave-button"
                                        >
                                            <LogOut class="h-4 w-4" />
                                        </Button>
                                    {/snippet}
                                </TooltipTrigger>
                                <TooltipContent>
                                    <p>Leave team</p>
                                </TooltipContent>
                            </Tooltip>
                        {/if}

                        {#if team.role === 'member'}
                            <Tooltip>
                                <TooltipTrigger>
                                    {#snippet child({ props })}
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            asChild
                                            {...props}
                                        >
                                            {#snippet children(buttonProps)}
                                                <Link
                                                    {...buttonProps}
                                                    href={edit(team.slug)}
                                                    data-test="team-view-button"
                                                >
                                                    <Eye class="h-4 w-4" />
                                                </Link>
                                            {/snippet}
                                        </Button>
                                    {/snippet}
                                </TooltipTrigger>
                                <TooltipContent>
                                    <p>View team</p>
                                </TooltipContent>
                            </Tooltip>
                        {:else}
                            <Tooltip>
                                <TooltipTrigger>
                                    {#snippet child({ props })}
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            asChild
                                            {...props}
                                        >
                                            {#snippet children(buttonProps)}
                                                <Link
                                                    {...buttonProps}
                                                    href={edit(team.slug)}
                                                    data-test="team-edit-button"
                                                >
                                                    <Pencil class="h-4 w-4" />
                                                </Link>
                                            {/snippet}
                                        </Button>
                                    {/snippet}
                                </TooltipTrigger>
                                <TooltipContent>
                                    <p>Edit team</p>
                                </TooltipContent>
                            </Tooltip>
                        {/if}
                    </div>
                </TooltipProvider>
            </div>
        {/each}

        {#if teams.length === 0}
            <p class="py-8 text-center text-muted-foreground">
                You don't belong to any teams yet.
            </p>
        {/if}
    </div>
</div>

<LeaveTeamModal bind:open={leaveTeamDialogOpen} team={teamLeaving} />
