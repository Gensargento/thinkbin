<script setup>
import Card from 'primevue/card';
const props = defineProps({
    notes: Array,
});
function strip(noteString) {
    return noteString.replace(/<\/?[^>]+>/gi, ' ');
}
</script>

<template>
    <div class="flex flex-col">
        <a href="/n">
            <Card class="w-60" v-for="note in props.notes" :key="note.title">
                <template #title>{{ strip(note.title) }}</template>
                <template #content>
                    <p class="m-0">{{ strip(note.content.slice(0, 10)) + '...' }}</p>
                </template>
            </Card>
        </a>
    </div>
</template>
