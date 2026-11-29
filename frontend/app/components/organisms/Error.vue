<template>
    <div class="flex flex-col items-center justify-center w-full text-center gap-6 h-full">
    <h1 v-if="isRateLimited" class="text-white text-3xl">Too many requests, please try again later</h1>
    <h1 v-else class="text-white text-3xl">Oops something went wrong...<br/>Please try again!</h1>
    <img src="/icons/error.svg" alt="Error" class="w-100 h-100" />
    </div>
</template>

<script setup>
const route = useRoute()
const isRateLimited = route.query.reason === 'rate-limit'
</script>