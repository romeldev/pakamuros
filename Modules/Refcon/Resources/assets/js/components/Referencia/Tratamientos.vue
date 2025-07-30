<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>mdi-needle</v-icon>
            <b>TRATAMIENTO</b>
            <v-btn x-small rounded class="primary ml-2" v-if="!readonly" @click="openBuscarMedicamento()">
                <v-icon left x-small>mdi-magnify</v-icon><span class="ml-n2">Buscar</span>
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="form.Tratamientos"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >
                <template v-slot:[`item.Frecuencia`]="{ item, index }" >
                    <textarea rows="1"
                        :readonly="readonly"
                        v-model="item.Frecuencia"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.Frecuencia`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.Frecuencia`) || '' "
                    />
                </template>
                <template v-slot:[`item.Periodo`]="{ item, index }" >
                    <input type="number"
                        :readonly="readonly"
                        v-model="item.Periodo"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.Periodo`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.Periodo`) || '' "
                    >
                </template>
                <template v-slot:[`item.Cantidad`]="{ item, index }" >
                    <input type="number"
                        :readonly="readonly"
                        v-model="item.Cantidad"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.Cantidad`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.Cantidad`) || '' "
                    >
                </template>
                <template v-slot:[`item.IdUnidadTiempo`]="{ item, index }" >
                    <select
                        :disabled="readonly"
                        v-model="item.IdUnidadTiempo"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.IdUnidadTiempo`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.IdUnidadTiempo`) || '' "
                    >
                        <option
                            v-for="(x, key) in unidadesTiempo"
                            :key="key"
                            :value="x.value"
                            v-html="x.text"
                        ></option>
                    </select>
                </template>
                <template v-slot:[`item.CodigoDx`]="{ item, index }" >
                    <select
                        :disabled="readonly"
                        v-model="item.CodigoDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.CodigoDx`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.CodigoDx`) || '' "
                    >
                        <option
                            v-for="(x, key) in form.Diagnosticos"
                            :key="key"
                            :value="x.Codigo"
                            v-html="x.Codigo"
                            :title="x.Descripcion"
                        ></option>
                    </select>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="removeItem(item)" icon x-small :disabled="readonly">
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <BuscarMedicamento
            ref="BuscarMedicamento"
            @click:select="handleBuscarMedicamento"
            :closeAfterSelect="false"
        />
    </v-card>
</template>

<script>
import BuscarMedicamento from './BuscarMedicamento.vue'
export default {
    components: {
        BuscarMedicamento
    },

    props: {
        form: {
            type: Object,
            required: true
        },

        unidadesTiempo: {
            type: Array,
            default: () => []
        },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { text: 'Código', value: 'Codigo', align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Cantidad', value: 'Cantidad', width: 80, align: 'center' },
                { text: 'Frecuencia', value: 'Frecuencia' },
                { text: 'Periodo', value: 'Periodo', width: 80, align: 'center' },
                { text: 'Ud. Tiempo', value: 'IdUnidadTiempo', width: 100, align: 'center' },
                { text: 'DX', value: 'CodigoDx', width: 80, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 60, align: 'center' }
            ],
        }
    },

    methods: {
        openBuscarMedicamento(){
            this.$refs.BuscarMedicamento.open()
        },

        handleBuscarMedicamento({item}) {
            const itemFound = this.form.Tratamientos.find(x => x.Codigo === item.Codigo)

            if(itemFound) {
                this.$toast('warning', `El medicamento <b>${itemFound.Codigo}</b> ya está agregado.`)
                return
            }

            this.form.Tratamientos.push({
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                Cantidad: null,
                Frecuencia: null,
                Periodo: null,
                IdUnidadTiempo: null,
                CodigoDx: null,
            })

        },

        removeItem(item) {
            const index = this.form.Tratamientos.findIndex(x => x.Codigo === item.Codigo)
            this.form.Tratamientos.splice(index, 1)
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;

        background: rgb(211, 211, 211);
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
