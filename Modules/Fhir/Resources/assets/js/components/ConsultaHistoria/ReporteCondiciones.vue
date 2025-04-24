<template>
    <div>
        <div class="h6 renhice--text">{{ title }}</div>

        <ul class="mb-0">
            <li v-for="(item, key) in items" :key="key">
                <label>
                    <span>
                        {{ `${item.codigo} - ${item.descripcion}` }}
                    </span>

                    <v-chip
                        v-if="item.estado"
                        x-small
                        label
                        class="default ml-2"
                    >
                        {{ item.estado.toUpperCase() }}
                    </v-chip>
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
            title: "CONDICIONES",
        };
    },
};
</script>

<style>
</style>
