<template>
    <div>
        <div class="h6 repositorio--text">{{ title }}</div>
        <ul class="mb-0">
            <li v-for="(item, key) in items" :key="key">
                <span>{{ item.text }}</span>
                <span v-if="item.dosageText">{{ `: ${item.dosageText}` }}</span>
                <v-icon small
                    v-if="item.dosageRoute"
                    :title="`Via: ${item.dosageRoute}`"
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
