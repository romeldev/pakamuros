<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>TRATAMIENTO</b>
            <v-btn x-small rounded class="primary ml-3" @click="openBuscarMedicamento()">
                Buscar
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
                        v-model="item.Cantidad"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.Cantidad`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.Cantidad`) || '' "
                    >
                </template>
                <template v-slot:[`item.UnidadTiempo`]="{ item, index }" >
                    <select
                        v-model="item.UnidadTiempo"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Tratamientos.${index}.UnidadTiempo`)
                        }"
                        :title="form.errors.get(`Tratamientos.${index}.UnidadTiempo`) || '' "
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
                    <v-btn @click="removeItem(item)" icon small>
                        <v-icon>mdi-delete-empty-outline</v-icon>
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
        }
    },

    data() {
        return {
            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Cant', value: 'Cantidad', width: 80, align: 'center' },
                { text: 'Frecuencia', value: 'Frecuencia' },
                { text: 'Periodo', value: 'Periodo', width: 80 },
                { text: 'U.Tiempo', value: 'UnidadTiempo', width: 100 },
                { text: 'DX', value: 'CodigoDx', width: 80, align: 'center' },
                { text: '', value: 'actions', width: 60, align: 'right' }
            ],

            unidadesTiempo: [
                { value: 31, text: 'Día' },
                { value: 35, text: 'Hora' },
                { value: 81, text: 'Semana' },
                { value: 82, text: 'Mes' },
                { value: 83, text: 'Año' },
                { value: 84, text: 'Minuto' },
                { value: 85, text: 'Segundo' },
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
                UnidadTiempo: null,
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
