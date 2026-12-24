<script lang="ts" setup>
import {computed, ModelRef} from "vue";
import {CurrencyInput} from "@/components/ui/currencyInput";
import {formatNumber} from "@/composables/formatNumber";
import CurrencySelect from "./CurrencySelect.vue";


interface Props {
    variant: string
    currency: string
}

const amount: ModelRef<string | number | undefined> = defineModel()
const formattedAmount = computed(() => {
    if (typeof (amount.value) === "number") {
        return formatNumber(amount.value)
    }
    return undefined;
})

defineProps<Props>()

</script>

<template>
    <div
        class="bg-neutral-600 border border-neutral-500 rounded-16 flex flex-col justify-between w-full p-4 h-27.25">
        <h2 class="text-preset-4 text-neutral-100 uppercase">{{ variant }}
        </h2>
        <div
            class="w-full flex justify-between items-center mt-auto">
            <CurrencyInput v-model="formattedAmount" :class="variant ===
            'receive' ?
            'text-lime-500!' :
                  'text-neutral-50'" :disabled="variant === 'receive'"
                           class="text-preset-1 field-sizing-content! rounded-8 px-0"/>
            <CurrencySelect :currency="currency" :variant="variant"/>
        </div>
    </div>
</template>
