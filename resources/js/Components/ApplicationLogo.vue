<script setup>
defineProps({
    class: String,
});
</script>

<template>
    <div :class="class">
        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-orange-600 bg-clip-text text-transparent">
            Lazhopee
        </span>
    </div>
</template>