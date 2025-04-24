<template>
    <div>
        <div class="h6 renhice--text">{{ title }}</div>
        <ul class="mb-0">
            <li v-for="(item, key) in items" :key="key">
                <span>{{ item.medicamento }}</span>
                <span v-if="item.indicacion">{{ `: ${item.indicacion}` }}</span>
                <v-icon small
                    v-if="item.via"
                    :title="`Via: ${item.via}`"
                >mdi-filter-outline</v-icon>
            </li>
        </ul>
        <!-- <div class="text-caption" style="margin-left: 8px;">SIN REGISTROS</div> -->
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
            title: "MEDICAMENTOS",
        };
    },
};
</script>

<style>
</style>
