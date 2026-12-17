<template>
    <component :is="to ? RouterLink : 'div'" :to="to" class="stat-card group p-5 flex flex-col gap-3" :class="{ 'cursor-pointer': to }">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm" style="color: var(--cor-texto-2)">{{ label }}</p>
            <span class="panel-icon">
                <component :is="icon" class="w-4 h-4" />
            </span>
        </div>

        <div v-if="loading" class="shimmer h-9 w-24 rounded-md"></div>
        <p v-else class="lap-numero">{{ value }}</p>

        <p v-if="hint && !loading" class="lap-variacao" :class="{ 'lap-alerta-texto': warning }">{{ hint }}</p>

        <!-- peça quieta de dado real (casas, composição) -->
        <slot v-if="!loading" />
    </component>
</template>

<script setup>
import { RouterLink } from 'vue-router'

defineProps({
    label: String,
    value: [Number, String],
    icon: [Object, Function],
    to: String,
    hint: String,
    warning: Boolean,
    loading: Boolean,
})
</script>
