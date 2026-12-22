<script lang="ts" setup>
import {Head, usePage} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import type {LatestRates} from '@/types/data'
import TickerTape from "@/components/headers/TickerTape.vue";
import RateCard from "./RateCard.vue";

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
        class="flex w-full h-full flex-col gap-10 overflow-x-auto px-4 py-8"
    >
        <div class="w-full flex flex-col gap-4 items-start">
            <h1 class="text-preset-2 text-neutral-50 uppercase">check the
                rate</h1>
            <div
                class="bg-neutral-700 rounded-20 flex flex-col p-4 gap-4 w-full">
                <RateCard variant="send"/>
                <RateCard variant="receive"/>
            </div>
        </div>
    </div>
</template>
