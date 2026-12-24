<script lang="ts" setup>

import type {HTMLAttributes} from "vue";
import {cn} from "@/lib/utils";
import Input from "../input/Input.vue";
import {useVModel} from "@vueuse/core";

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
      'h-10 field-sizing-content min-w-0 rounded-8 bg-transparent text-preset-1',
      'focus-visible:outline-0 focus-visible:border focus-visible:border-lime-500',
      'disabled:pointer-events-none disabled:cursor-not-allowed disabled-text-lime-500',
      'aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive',
      props.class,
    )"
        data-slot="input"
    >
</template>

<style scoped>

</style>
