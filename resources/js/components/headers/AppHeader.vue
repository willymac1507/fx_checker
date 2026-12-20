<script lang="ts" setup>

import AppLogoIcon from "@/components/AppLogoIcon.vue";
import {Comparison} from "@/types/data";

const comparisons: Comparison[] = [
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

    </div>

</template>

