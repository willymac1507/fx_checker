<script lang="ts" setup>
import type {HTMLAttributes} from "vue"
import {useVModel} from "@vueuse/core"
import {cn} from "@/lib/utils"

const props = defineProps<{
    defaultValue?: string | number
    modelValue?: string | number
    class?: HTMLAttributes["class"]
}>()

const emits = defineEmits<{
    (e: "update:modelValue", payload: string | number): void
}>()

const modelValue = useVModel(props, "modelValue", emits, {
    passive: true,
    defaultValue: props.defaultValue,
})
</script>

<template>
    <input
        v-model="modelValue"
        :class="cn(
      'placeholder:text-muted-foreground placeholder:text-preset-5 h-9 w-full min-w-0 rounded-6 border bg-transparent px-3 py-3 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 text-preset-5 border-neutral-200 ',
      'focus-visible:outline-0 focus-visible:border-lime-500',
      'aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive',
      props.class,
    )"
        data-slot="input"
    >
</template>
