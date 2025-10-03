<template>
    <div v-if="message">
        <p class="text-sm text-red-600 mt-2"> {{ message }}</p>
    </div>
</template>

<script setup>
    defineProps({
        message: String
    })
</script>
