<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex align-center py-2">
            <div class="flex-grow-1 text-center font-weight-bold">
                {{ title }}
            </div>
            <BuscarInstrumentoQuirurgicoDialog ref="BuscarInstrumentoQuirurgicoDialog" @select="handleBuscarServicio" :close-after-select="false"
                v-if="!readonly" />
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:[`item.Cantidad`]="{ item, index }">
                    <input v-model="item.Cantidad" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Cantidad`)
                    }" :readonly="readonly" />
                </template>
                <template v-slot:[`item.Observaciones`]="{ item, index }">
                    <input v-model="item.Observaciones" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Observaciones`)
                    }" :readonly="readonly" />
                </template>
                <template v-slot:[`item.IdInstrumento`]="{ item, index }">
                    <input v-model="item.IdInstrumento" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.IdInstrumento`)
                    }" :readonly="readonly" />
                </template>   <template v-slot:[`item.IdTipoInstrumento`]="{ item, index }">
                    <input v-model="item.IdTipoInstrumento" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.IdTipoInstrumento`)
                    }" :readonly="readonly" />
                </template>
                <template v-slot:[`item.Observaciones`]="{ item, index }">
                    <input v-model="item.Observaciones" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Observaciones`)
                    }" :readonly="readonly" />
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        title: {
            type: String,
            default: 'I. INSTRUMENTAL QUIRURGICO'
        },

        form: {
            type: Object,
            required: true
        },

        formKey: {
            type: String,
            required: true
        },

        readonly: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            apiResource: '/cqx/reporte-cirujano',
            loading: false,
            headers: [
                { text: 'NOMBRE DEL EQUIPO', value: 'Nombre', width: 200 },
                { text: 'Nª  DE PIEZAS', value: 'Cantidad', width: 150 },
                { text: 'OBSERVACIONES', value: 'Observaciones', width: 150 },
                // { text: 'IdInstrumento', value: 'IdInstrumento', width: 150 },
                // { text: 'IdTipoInstrumento', value: 'IdTipoInstrumento', width: 150 },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },
    computed: {
        items() {
            return this.form[this.formKey]
        },

        diagnosticos() {
            return this.form.Diagnosticos
        },
    },

    methods: {
        handleBuscarServicio(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdInstrumento === item.IdInstrumento)

            if(foundItem) {
                this.$toast('warning', `La cirugía ${item.Codigo} ya ha sido agregada`)
                return
            }
            this.items.push({
                IdInstrumento: item.IdInstrumento,
                Codigo: item.Codigo,
                Nombre: item.Nombre,
                IdTipoInstrumento: item.IdTipoInstrumento,

            })
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdInstrumento === item.IdInstrumento)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
        background-color: #D7D7D7 !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
