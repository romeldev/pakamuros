<template>
    <VSelectPaginate v-model="valueCmp" :top="top" :add-params="propsCmp" item-value="product_view" :readonly="readonly"
        @click:item="$emit('click:item', $event)" ref="menu" @click:clear="$emit('click:clear')" :outlined="outlined"
        :label="label" api="/common" service="getVSelectServicio" :search="search" :errors="errors">
        <template #body="{ items, selectedItem, clickItem }">
            <table width="100%">
                <thead>
                    <tr class="disabled">
                        <td width="10%"><strong>CODIGO</strong></td>
                        <td width="80%"><strong>PRODUCTO</strong></td>
                        <td width="10%"><strong>PRECIO</strong></td>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, idx) in items" :key="idx" :ref="`item${idx}`" :id="`item${idx}`"
                        :class="{ 'selected': idx == selectedItem }" @click="clickItem(item, idx)">
                        <td width="10%">{{ item.Codigo }}</td>
                        <td width="80%">{{ item.Nombre }}</td>
                        <td width="10%"> S/.{{ item.Precio }}</td>
                    </tr>
                </tbody>
            </table>
        </template>
    </VSelectPaginate>
</template>
<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: String, default: null },
        top: { type: Boolean, default: false },
        label: { type: String },
        readonly: { type: Boolean, default: false },
        outlined: { type: Boolean, default: false },
        search: { type: Boolean, required: true },
        IdTipoFinanciamiento: { type: String / Number, required: true },
        errors: { type: String / Array }
    },
    computed: {
        propsCmp() {
            return {
                IdTipoFinanciamiento: this.IdTipoFinanciamiento,
            }
        },
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
    methods: {
        focus() {
            this.$refs.menu.focus();
        }
    }
}
</script>

<style scoped>
.selected {
    background-color: rgba(25, 118, 210, 0.12);
    color: #1976d2;
    border-color: #1976d2;
}

.selected * {
    color: inherit !important;
}

table {
    font-size: 0.8rem;
}

tr:hover {
    background-color: rgba(25, 118, 210, 0.12);
    color: #1976d2;
    border-color: #1976d2;
}

.disabled {
    background-color: #f5f5f5;
    color: #757575;
}
</style>
