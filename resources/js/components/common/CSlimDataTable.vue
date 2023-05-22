<template>
    <v-data-table dense :headers="respHeaders" :items="items" loading-text="Cargando..." :footer-props="{
        'items-per-page-options': [perPage],
    }" :items-per-page="perPage">
        <template v-for="head in respHeaders" v-slot:[`item.${head.value}`]="{ item, index }">
            <slot :name="head.value" :item="item" :index="index">
                <template v-if="head.value != 'actions'">
                    {{ item[head.value] }}
                </template>
                <template v-else>
                    <v-btn icon @click="removeItem(index)" small>
                        <v-icon color="error">mdi-minus-circle-outline</v-icon>
                    </v-btn>
                </template>
            </slot>
        </template>
    </v-data-table>
</template>
<script>
export default {
    props: {
        respHeaders: { type: Array, default: () => Array() },
        actions: { type: String, default: "CREATE" },
        items: { type: Array, default: () => Array() },
        perPage: { type: Number, default: 5 },
    },
    methods: {
        removeItem(index) {
            this.items.splice(index, 1);
        },
    },
};
</script>

<style></style>
