<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DIAGNÓSTICOS</b>
            <v-btn x-small rounded class="primary ml-3" @click="openBuscarDiagnostico()">
                Buscar
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="form.Diagnosticos"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >
                <template v-slot:[`item.IdTipoDx`]="{ item, index }" >
                    <select
                        v-model="item.IdTipoDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Diagnosticos.${index}.IdTipoDx`)
                        }"
                        :title="form.errors.get(`Diagnosticos.${index}.IdTipoDx`) || '' "
                    >
                        <option :value="null">Select</option>
                        <option
                            v-for="(x, key) in tiposDx"
                            :key="key"
                            :value="x.value"
                            v-html="x.text"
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

        <BuscarDiagnostico
            ref="BuscarDiagnostico"
            @click:select="handleBuscarDiagnostico"
            :closeAfterSelect="false"
        />
    </v-card>
</template>

<script>
import BuscarDiagnostico from './BuscarDiagnostico.vue'
export default {
    components: {
        BuscarDiagnostico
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
                { text: 'CIEX', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Tipo DX', value: 'IdTipoDx', width: 120, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'right' }
            ],

            tiposDx: [
                { value: 'D', text: 'Definitivo' },
                { value: 'P', text: 'Presuntivo' },
                { value: 'R', text: 'Repetitivo' },
            ],
        }
    },

    methods: {
        openBuscarDiagnostico(){
            this.$refs.BuscarDiagnostico.open()
        },

        handleBuscarDiagnostico({item}) {
            const itemFound = this.form.Diagnosticos.find(x => x.Codigo === item.CodigoSinPto)

            if(itemFound) {
                this.$toast('warning', `El diagnóstico <b>${itemFound.Ciex}</b> ya está agregado.`)
                return
            }

            this.form.Diagnosticos.push({
                Codigo: item.CodigoSinPto,
                Descripcion: item.Descripcion,
                IdTipoDx: null,
            })
        
        },

        removeItem(item) {

            // verificar si el diagnostico no esta usando en un tratamiento
            const medicamentoFound = this.form.Tratamientos.find(x => x.CodigoDx === item.Ciex)
            if(medicamentoFound) {
                this.$toast('warning', `El diagnóstico <b>${item.Ciex}</b> está siendo usado en un tratamiento.`)
                return
            }

            const index = this.form.Diagnosticos.findIndex(x => x.Ciex === item.Ciex)
            this.form.Diagnosticos.splice(index, 1)
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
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
