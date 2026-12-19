<script lang="ts" setup>
interface Props {
    comparison: string
    exchangeRate: number
    diff: number
}

const props = defineProps<Props>()

function getColor(diff: number) {
    if (diff >= 0) {
        return 'before:mr-0.5 before:content-["▲"] text-green-500'
    }
    return 'before:mr-0.5 before:content-["▼"] text-red-500'
}

</script>

<template>
    <div
        class="w-42.75 h-8.5 flex justify-between items-center p-3 text-preset-6 uppercase bg-neutral-700 border-r border-r-neutral-500">
        <span class="text-neutral-200">{{ comparison }}</span>
        <span class="text-neutral-50">{{ exchangeRate }}</span>
        <span :class="getColor(diff)">{{ diff }}%</span>

    </div>
</template>

<style scoped>

</style>
