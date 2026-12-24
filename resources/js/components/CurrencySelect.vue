<script lang="ts" setup>
import {getFlag} from "@/composables/getCurrencyData";
import chevronDown from '@/assets/images/icon-chevron-down.svg'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger
} from "@/components/ui/select";
import {inject, ref, watch} from "vue";
import type {Currency, LatestRate} from '@/types/data'
import {useCurrenciesStore} from "@/stores/currencies";
import {usePage} from "@inertiajs/vue3";

interface Props {
    currency: string
    variant: string
}

const props = defineProps<Props>()
const page = usePage()

const store = useCurrenciesStore()

const pairs: LatestRate[] | undefined = inject('data')
const allCurrencies: Currency[] = page.props.currencies

const baseCurrency = ref(allCurrencies.find((currency) =>
    currency.id === store.base))

const quoteCurrency = ref(allCurrencies.find((currency) =>
    currency.id === store.quote))

const selectedCurrency = ref(props.variant === 'send' ?
    baseCurrency.value :
    quoteCurrency.value)

watch(selectedCurrency, () => {
    if (props.variant === 'send') {
        store.base = selectedCurrency.value!.id
    } else {
        store.quote = selectedCurrency.value!.id
    }
})

</script>

<template>
    <Select v-model="selectedCurrency">
        <SelectTrigger asChild>
            <button
                class="p-2.5 w-[96px] h-10 rounded-8 bg-neutral-500 border border-neutral-400 flex justify-between items-center">
                <img
                    :src="getFlag(selectedCurrency!['iso-code'].toLowerCase())"
                    alt="flag"
                    class="size-5">
                <span
                    class="text-preset-4 text-neutral-50 uppercase">
                    {{ selectedCurrency!['iso-code'] }}
                </span>
                <img :src="chevronDown" alt="down">
            </button>
        </SelectTrigger>
        <SelectContent class="bg-neutral-500">
            <SelectItem v-for="currency in allCurrencies"
                        :value="currency">
                {{ currency['iso-code'] }}
            </SelectItem>
        </SelectContent>

    </Select>
</template>
