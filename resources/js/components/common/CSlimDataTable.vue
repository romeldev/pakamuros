<template>
    <v-card outlined>
        <v-data-table dense :headers="respHeaders" :items="itemsWithIndex" loading-text="Cargando..." disable-sort
            :show-select="showSelect" :item-key="itemKey" :single-select="singleSelect" v-model="selectedComp"
            :items-per-page="perPage" :footer-props="{ 'items-per-page-options': [perPage], }">
            <template v-slot:top>
                <slot name="top"></slot>
            </template>
            <template v-for="head in respHeaders" v-slot:[`item.${head.value}`]="{ item, index }">
                <slot :name="head.value" :item="item" :index="index">
                    <template v-if="head.value != 'actions'">
                        {{ item[head.value] }}
                    </template>
                    <template v-else>
                        <v-btn icon @click="removeItem(item.idx_xyz)" small :disabled="readonly">
                            <v-icon color="error">mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </slot>
            </template>
            <template #footer.prepend>
                <slot name="footer.prepend"></slot>
            </template>
        </v-data-table>
    </v-card>
</template>
<script>
export default {
    props: {
        respHeaders: { type: Array, default: () => Array() },
        actions: { type: String, default: "CREATE" },
        items: { type: Array, default: () => Array() },
        perPage: { type: Number, default: 5 },
        showSelect: { type: Boolean, default: false },
        itemKey: { type: String, default: "id" },
        singleSelect: { type: Boolean, default: false },
        selected: { type: Array, default: () => Array() },
        readonly: { type: Boolean, default: false },
    },
    computed: {
        selectedComp: {
            get() {
                return this.selected;
            },
            set(val) {
                this.$emit("update:selected", val);
            },
        },
        itemsWithIndex() {
            return this.items.map((item, index) => {
                item.idx_xyz = index;
                return item;
            });
        },
    },
    methods: {
        removeItem(index) {
            let rm = this.items.splice(index, 1);
            this.$emit("removed", rm[0]);
        },
    },
};
</script>

<style></style>
