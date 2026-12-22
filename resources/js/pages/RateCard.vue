<script lang="ts" setup>
import usFlag from '@/assets/flags/us.webp'
import chevronDown from '@/assets/images/icon-chevron-down.svg'

interface Props {
    variant: string
}

defineProps<Props>()

</script>

<template>
    <div
        class="bg-neutral-600 border border-neutral-500 rounded-16 flex flex-col justify-between w-full p-4 h-27.25">
        <h2 class="text-preset-4 text-neutral-100 uppercase">{{ variant }}
        </h2>
        <div
            class="w-full flex justify-between items-center mt-auto">
            <span :class="variant === 'receive' ? 'text-lime-500' :
                  'text-neutral-50'"
                  class="text-preset-1">1,000</span>
            <button
                class="p-2.5 w-[96px] h-10 rounded-8 bg-neutral-500 border border-neutral-400 flex justify-between items-center">
                <img :src="usFlag" alt="flag" class="size-5">
                <span
                    class="text-preset-4 text-neutral-50 uppercase">
                                usd</span>
                <img :src="chevronDown" alt="down">
            </button>
        </div>
    </div>
</template>
