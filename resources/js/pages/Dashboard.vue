<script lang="ts" setup>
import {Head, usePage} from '@inertiajs/vue3';
import {dashboard} from '@/routes';
import type {LatestRate} from '@/types/data'
import TickerTape from "@/components/headers/TickerTape.vue";
import RateCard from "../components/RateCard.vue";
import exchangeIcon from '@/assets/images/icon-exchange.svg'
import {computed, provide, ref, watch} from "vue";
import {useCurrenciesStore} from "@/stores/currencies";

interface Props {
    data: LatestRate[]
}

const page = usePage()
const store = useCurrenciesStore()
const props = defineProps<Props>()
const allCurrencies = page.props.currencies
provide('data', props.data)
const api = 'https://api.frankfurter.dev'
const base = computed(() => {
    return allCurrencies.find((currency) => currency.id === store.base)!['iso-code']
})
const quote = computed(() => {
    return allCurrencies.find((currency) => currency.id === store.quote)!['iso-code']
})

const comparisonPair = ref(props.data[0])
const sendAmount = ref(1000)
const receiveAmount = computed(() => {
    return Math.round(sendAmount.value * comparisonPair.value.rate)
})

watch([base, quote], async () => {
    const data = await
        fetch(`${api}/v2/rate/${base.value.toLowerCase()}/${quote.value.toLowerCase()}`)
    comparisonPair.value = await data.json()
    console.log(comparisonPair)
})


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
        <div class="w-full flex flex-col items-start">
            <h1 class="text-preset-2 text-neutral-50 uppercase mb-4">check the
                rate</h1>
            <div
                class="bg-neutral-700 rounded-t-20 border-b border-b-dashed border-b-neutral-500 flex flex-col items-center p-4 gap-4 w-full">
                <RateCard
                    v-model="sendAmount"
                    :currency="comparisonPair.base.toLowerCase()"
                    variant="send"/>
                <button
                    class="size-12 bg-neutral-600 border border-neutral-500 p-3.5 rounded-8">
                    <img :src="exchangeIcon" alt="fx" class="rotate-90">
                </button>
                <RateCard v-model="receiveAmount"
                          :currency="comparisonPair.quote.toLowerCase()"
                          variant="receive"/>
            </div>
            <div
                class="bg-neutral-700 rounded-b-20 flex flex-col items-center gap-4 w-full p-4">
                <span class="text-preset-6 text-neutral-50 uppercase">
                    1 {{ comparisonPair.base }} = {{
                        comparisonPair.rate
                    }} {{
                        comparisonPair.quote
                    }}
                </span>
            </div>
        </div>
    </div>
</template>
