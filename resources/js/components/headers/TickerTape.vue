<script lang="ts" setup>
import TickerItem from "@/components/TickerItem.vue"
import {Vue3Marquee} from "vue3-marquee";
import {LatestRates} from "@/types/data";

interface Props {
    data: LatestRates[]
}

defineProps<Props>()

</script>

<template>
    <Vue3Marquee :duration="data.length * 2.5" :pause-on-hover="true"
                 class="text-white">
        <TickerItem v-for="comp in data"
                    :comparison="`${comp.base}/${comp.quote}`"
                    :diff="comp.diff"
                    :exchange-rate="comp.rate"/>
    </Vue3Marquee>
</template>
