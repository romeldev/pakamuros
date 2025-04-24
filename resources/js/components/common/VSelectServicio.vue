<template>
    <VSelectPaginate v-model="valueCmp" :top="top" :add-params="addParamsCmp" item-value="product_view"
        :itemTextFn="itemTextFn" :readonly="readonly" :outlined="outlined" @click:item="$emit('click:item', $event)"
        ref="menu" @click:clear="$emit('click:clear')" api="/common" :search="search" service="vSelectServicios"
        :error-messages="errors" :background-color="backgroundColor">
        <template #prepend v-if="create">
            <v-tooltip bottom>
                <template v-slot:activator="{ on, attrs }">
                    <v-btn icon v-bind="attrs" v-on="on" @click="$refs.formRef?.openForm()" color="primary">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
                </template>
                <span>
                    Agregar registro
                </span>
            </v-tooltip>
            <Form ref="formRef" @event:success="$refs.menu?.onSearch()" />
        </template>
    </VSelectPaginate>
</template>
<script>
import Form from "./VSelectPaginate.vue";
export default {
    components: {
        Form
    },
    model: { prop: "value", event: "input" },
    props: {
        value: { type: String, default: null },
        itemTextFn: { type: Function },
        top: { type: Boolean, default: false },
        outlined: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        search: { type: Boolean, required: true },
        create: { type: Boolean, default: false },
        backgroundColor: { type: String, default: "blue lighten-4" },
        addParams: { type: Object },
        errors: { type: String / Array },
        IdTipoFinanciamiento: { type: String / Number, required: true },
    },
    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
        addParamsCmp() {
            if (this.addParams) {
                return Object.assign({}, this.addParams, { IdTipoFinanciamiento: this.IdTipoFinanciamiento });
            } else {
                return { IdTipoFinanciamiento: this.IdTipoFinanciamiento };
            }
        }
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
    /* Fondo con opacidad */
    color: #1976d2;
    /* Color del texto */
    border-color: #1976d2;
    /* Opcional: para bordes o enfoque */
}

.selected * {
    color: inherit !important;
    /* Mantiene el color de los elementos dentro de la fila */
}

table {
    font-size: 0.8rem;
}

.disabled {
    background-color: #f5f5f5;
    color: #757575;
}
</style>
