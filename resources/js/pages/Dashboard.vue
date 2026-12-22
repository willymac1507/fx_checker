<script lang="ts" setup>
import {Head, usePage} from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import {dashboard} from '@/routes';
import type {LatestRates} from '@/types/data'
import TickerTape from "@/components/headers/TickerTape.vue";

interface Props {
    data: LatestRates[]
}

const props = defineProps<Props>()
const page = usePage()

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard"/>
    <div class="flex justify-start max-h-8.5 w-full">
        <div
            class="bg-lime-500 text-neutral-900 uppercase text-preset-6 min-w-25.5 py-3 pl-5.5 pr-2 relative">
            <p
                class="absolute left-2 top-3.5 w-1.5 h-1.5 rounded-full bg-neutral-900"></p>
            live markets
        </div>
        <Suspense>
            <TickerTape :data="data"/>
        </Suspense>
    </div>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern/>
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern/>
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern/>
            </div>
        </div>
        <div
            class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
        >
            <PlaceholderPattern/>
        </div>
    </div>
</template>
