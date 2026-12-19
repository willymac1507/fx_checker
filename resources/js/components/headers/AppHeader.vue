<script lang="ts" setup>

import AppLogoIcon from "@/components/AppLogoIcon.vue";
import {Vue3Marquee} from "vue3-marquee";
import TickerItem from "@/components/TickerItem.vue";

const comparisons = [
    {
        comparison: 'usd/jpy',
        diff: 0.04,
        exchange: 157.91
    },
    {
        comparison: 'gbp/usd',
        diff: -0.22,
        exchange: 1.3575
    },
    {
        comparison: 'usd/chf',
        diff: 0.13,
        exchange: 0.9098
    },
    {
        comparison: 'eur/gbp',
        diff: 0.11,
        exchange: 0.8633
    },
    {
        comparison: 'aud/usd',
        diff: 0.08,
        exchange: 0.7208
    },
    {
        comparison: 'usd/cad',
        diff: 0.04,
        exchange: 1.3815
    }
]
</script>

<template>
    <div class="w-full p-4 flex justify-between items-center">
        <AppLogoIcon :height="20"/>
        <div class="ml-auto text-preset-6 text-neutral-200 uppercase">
            55 currencies • eod • ecb data
        </div>
    </div>
    <div>
        <div class="flex justify-start max-h-8.5 w-full">
            <div
                class="bg-lime-500 text-neutral-900 uppercase text-preset-6 min-w-25.5 py-3 pl-5.5 pr-2 relative">
                <p
                    class="absolute left-2 top-3.5 w-1.5 h-1.5 rounded-full bg-neutral-900"></p>
                live markets
            </div>
            <Vue3Marquee class="text-white">
                <TickerItem v-for="comp in comparisons"
                            :comparison="comp.comparison"
                            :diff="comp.diff"
                            :exchange-rate="comp.exchange"/>
            </Vue3Marquee>
        </div>
    </div>

</template>

<style scoped>

</style>
