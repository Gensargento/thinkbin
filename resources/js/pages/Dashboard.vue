<script setup>
import { router } from '@inertiajs/vue3';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import Button from 'primevue/button';
import Menu from 'primevue/menu';
import { reactive, ref } from 'vue';
import Notes from './Notes.vue';

defineProps({ errors: Object, notes: Array },{notes: Array});
const state = reactive({ toolbar: true });
const form = reactive({
    title: null,
    content: null,
});
const isInactive = ref(false);
function submit() {
    router.post('/notes', form);
}
function toggle() {
    if (isInactive.value == true) {
        isInactive.value = false;
    } else {
        isInactive.value = true;
    }
    console.log(isInactive.value);
}
function lineBreak() {}
const items = ref([
    {
        separator: true,
    },
    {
        label: 'Documents',
        items: [
            {
                label: 'New',
                icon: 'pi pi-plus',
                shortcut: '⌘+N',
            },
            {
                label: 'Search',
                icon: 'pi pi-search',
                shortcut: '⌘+S',
            },
        ],
    },
    {
        label: 'Profile',
        items: [
            {
                label: 'Settings',
                icon: 'pi pi-cog',
                shortcut: '⌘+O',
            },
            {
                label: 'Messages',
                icon: 'pi pi-inbox',
                badge: 2,
            },
            {
                label: 'Logout',
                icon: 'pi pi-sign-out',
                shortcut: '⌘+Q',
            },
        ],
    },
    {
        separator: true,
    },
]);
</script>
<template>
    <div class="flex">
        <Menu :model="items" class="h-full w-full md:w-60">
            <template #start>
                <span class="inline-flex items-center gap-1 px-2 py-2">
                    <svg width="35" height="40" viewBox="0 0 35 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-8">
                        <path
                            d="M25.87 18.05L23.16 17.45L25.27 20.46V29.78L32.49 23.76V13.53L29.18 14.73L25.87 18.04V18.05ZM25.27 35.49L29.18 31.58V27.67L25.27 30.98V35.49ZM20.16 17.14H20.03H20.17H20.16ZM30.1 5.19L34.89 4.81L33.08 12.33L24.1 15.67L30.08 5.2L30.1 5.19ZM5.72 14.74L2.41 13.54V23.77L9.63 29.79V20.47L11.74 17.46L9.03 18.06L5.72 14.75V14.74ZM9.63 30.98L5.72 27.67V31.58L9.63 35.49V30.98ZM4.8 5.2L10.78 15.67L1.81 12.33L0 4.81L4.79 5.19L4.8 5.2ZM24.37 21.05V34.59L22.56 37.29L20.46 39.4H14.44L12.34 37.29L10.53 34.59V21.05L12.42 18.23L17.45 26.8L22.48 18.23L24.37 21.05ZM22.85 0L22.57 0.69L17.45 13.08L12.33 0.69L12.05 0H22.85Z"
                            fill="var(--p-primary-color)"
                        />
                        <path
                            d="M30.69 4.21L24.37 4.81L22.57 0.69L22.86 0H26.48L30.69 4.21ZM23.75 5.67L22.66 3.08L18.05 14.24V17.14H19.7H20.03H20.16H20.2L24.1 15.7L30.11 5.19L23.75 5.67ZM4.21002 4.21L10.53 4.81L12.33 0.69L12.05 0H8.43002L4.22002 4.21H4.21002ZM21.9 17.4L20.6 18.2H14.3L13 17.4L12.4 18.2L12.42 18.23L17.45 26.8L22.48 18.23L22.5 18.2L21.9 17.4ZM4.79002 5.19L10.8 15.7L14.7 17.14H14.74H15.2H16.85V14.24L12.24 3.09L11.15 5.68L4.79002 5.2V5.19Z"
                            fill="var(--p-text-color)"
                        />
                    </svg>
                    <span class="text-xl font-semibold">PRIME<span class="text-primary">APP</span></span>
                </span>
            </template>
            <template #submenulabel="{ item }">
                <span class="text-primary font-bold">{{ item.label }}</span>
            </template>
            <template #item="{ item, props }">
                <a v-ripple class="flex items-center" v-bind="props.action">
                    <span :class="item.icon" />
                    <span>{{ item.label }}</span>
                    <Badge v-if="item.badge" class="ml-auto" :value="item.badge" />
                    <span v-if="item.shortcut" class="border-surface bg-emphasis text-muted-color ml-auto rounded border p-1 text-xs">{{
                        item.shortcut
                    }}</span>
                </a>
            </template>
            <template #end>
                <button
                    v-ripple
                    class="hover:bg-surface-100 dark:hover:bg-surface-800 relative flex w-full cursor-pointer items-start overflow-hidden rounded-none border-0 bg-transparent p-2 pl-4 transition-colors duration-200"
                >
                    <Avatar image="https://primefaces.org/cdn/primevue/images/avatar/amyelsner.png" class="mr-2" shape="circle" />
                    <span class="inline-flex flex-col items-start">
                        <span class="font-bold">Amy Elsner</span>
                        <span class="text-sm">Admin</span>
                    </span>
                </button>
            </template>
        </Menu>
        <div class="flex">
            <Notes />
        </div>
        <div class="flex">
            <form @submit.prevent="submit">
                <template v-if="isInactive">
                    <div id="my-toolbar" style="pointer-events: none">
                        <button class="ql-bold" :class="{ inactive: isInactive }"></button>
                        <button class="ql-italic"></button>
                        <button class="ql-underline"></button>
                        <button class="ql-strike"></button>
                        <button class="ql-blockquote"></button>
                        <button class="ql-code-block"></button>
                    </div>
                </template>
                <template v-else>
                    <div id="my-toolbar">
                        <button class="ql-bold" :class="{ inactive: isInactive }"></button>
                        <button class="ql-italic"></button>
                        <button class="ql-underline"></button>
                        <button class="ql-strike"></button>
                        <button class="ql-blockquote"></button>
                        <button class="ql-code-block"></button>
                    </div>
                </template>

                <input @focus="isInactive = true" id="title" placeholder="Title" v-model="form.title" name="title" class="w-full pl-3" />
                <QuillEditor
                    v-if="isInactive"
                    @focus="isInactive = false"
                    stlye="border: none;"
                    toolbar="#my-toolbar"
                    class="mb-0 h-50 w-320 border-0"
                    contentType="html"
                    v-model:content="form.content"
                    theme="snow"
                />
                <QuillEditor
                    v-else
                    @focus="isInactive = false"
                    stlye="border: none;"
                    toolbar="#my-toolbar"
                    class="mb-0 h-50 w-320 border-0"
                    contentType="html"
                    v-model:content="form.content"
                    theme="snow"
                />

                <Button @keyup.enter="lineBreak" type="submit" label="Save" class="mt-0" />
                <Button @click="toggle" label="toggle" class="mt-0" />
            </form>
        </div>
    </div>
</template>

<style>
#title {
    font-weight: bold;
    font-size: 30px;
}
.ql-editor {
    border: none;
}
.ql-blank {
    border: none;
}
.ql-container.ql-snow {
    border: none;
}
</style>
