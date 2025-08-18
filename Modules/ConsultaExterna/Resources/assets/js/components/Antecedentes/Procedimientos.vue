<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <BuscarServicioDialog ref="BuscarServicioDialog" @select="handleBuscarServicio" :close-after-select="false"
                v-if="!readonly" />
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <div style="height: 100px; overflow-y: auto;">
                <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                    hide-default-footer>
                    <template v-slot:[`item.Diagnostico`]="{ item, index }">
                        <select v-model="item.IdDiagnostico" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.IdDiagnostico`)
                        }" :readonly="readonly">
                            <option v-for="(dx, key) in diagnosticos" :key="key" :value="dx.IdDiagnostico"
                                :title="dx.Descripcion">
                                {{ dx.Codigo }}
                            </option>
                        </select>
                    </template>
                    <template v-slot:[`item.Tipo`]="{ item, index }">
                        <select v-model="item.Tipo" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Tipo`)
                        }" :readonly="readonly">
                            <option v-for="(item, key) in tiposDx" :key="key" :value="item.value">
                                {{ item.text }}
                            </option>
                        </select>
                    </template>
                    <template v-slot:[`item.EstablecimientoProcedimiento`]="{ item, index }">
                        <input v-model="item.EstablecimientoProcedimiento" type="text" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.EstablecimientoProcedimiento`)
                        }" :readonly="readonly" placeholder="Establecimiento" />
                    </template>
                    <template v-slot:[`item.FechaAntecedente`]="{ item, index }">
                        <input v-model="item.FechaAntecedente" type="date" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.FechaAntecedente`)
                        }" :readonly="readonly" placeholder="Fecha A." />
                    </template>


                    <template v-slot:[`item.actions`]="{ item }">
                        <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </div>
        </v-card-text>
    </v-card>
</template>

<script>
//import BuscarServicioDialog from '../../../../../../CentroQuirurgico/Resources/assets/js/components/ReporteAnestesiologo/BuscarServicioDialog.vue'
import BuscarServicioDialog from './BuscarServicioDialog.vue'
export default {
    components: {
        BuscarServicioDialog
    },

    props: {
        title: {
            type: String,
            default: 'PROCEDIMIENTOS REALIZADAS'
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

            headers: [
                { text: 'Código', value: 'Codigo', width: 100 },
                { text: 'Dx', value: 'Diagnostico', width: 100 },
                { text: 'Tipo', value: 'Tipo', width: 100 },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'Establecimiento', value: 'EstablecimientoProcedimiento' },
                { text: 'Fecha A.', value: 'FechaAntecedente' },
                { text: '', value: 'actions', width: 50 }
            ],

            tiposDx: [
                { text: 'A', value: 'A' },
                { text: 'B', value: 'B' },
                { text: 'C', value: 'C' },
                { text: 'D', value: 'D' },
            ]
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
            const foundItem = this.items.find(i => i.IdProducto === item.IdProducto)

            if (foundItem) {
                this.$toast('warning', `La cirugía ${item.Codigo} ya ha sido agregada`)
                return
            }

            this.items.push({
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                Nombre: item.Nombre,

                IdDiagnostico: null,
                Tipo: null,
            })
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;
    text-align-last: center !important;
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
