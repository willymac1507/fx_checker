<script lang="ts" setup>

import AppHeader from "@/components/headers/AppHeader.vue";
</script>

<template>
    <div class="w-full min-h-screen">
        <AppHeader></AppHeader>
        <slot/>
    </div>
</template>

