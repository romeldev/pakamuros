<template>
    <div>
        <div class="h6 renhice--text">{{ title }}</div>
        <ul class="mb-0">
            <li v-for="(item, key) in items" :key="key">

                <label>
                    {{ item.descripcion }}
                </label>
            </li>
        </ul>
    </div>
</template>

<script>
export default {
    props: {
        items: {
            type: Array,
            default: () => [],
        },
    },

    data() {
        return {
            title: "ALÉRGIAS",
        };
    },
};
</script>

<style>
</style>
