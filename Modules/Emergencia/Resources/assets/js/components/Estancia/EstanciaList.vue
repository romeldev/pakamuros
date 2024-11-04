<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>

            <v-btn color="primary"
                small
                @click="clickCrud()"
                v-if="_showBtnCreate"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro? $moment(item.FechaRegistro).format('DD/MM/YYYY HH:mm'): ''}}
                </template>
                <template v-slot:[`item.Cama`]="{ item }" >
                    {{ item.Cama?.Codigo }}
                </template>
                <template v-slot:[`item.Recibido`]="{ item }" >
                    <v-icon small color="green" v-if="item.Recibido" :title="item.FechaHoraOcupacion? $moment(item.FechaHoraOcupacion).format('DD/MM/YYYY HH:mm'): null">mdi-check-bold</v-icon>
                    <v-icon small color="red" v-else>mdi-close</v-icon>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-btn icon small
                        @click="clickCrud('delete', item)"
                        v-if="item.Secuencia!=1 && index==0 && item.Recibido==false"
                        title="Eliminar | Cancelar"
                        color="error"
                    >
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {

    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'DERIVACIONES DE SERVICIO',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'N°', value: 'Secuencia', align: 'center' },
                { text: 'Fecha', value: 'FechaRegistro' },
                { text: 'Médico Envía', value: 'MedicoEnvia' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Cama', value: 'Cama' },
                { text: 'Médico Recibe', value: 'MedicoRecibe' },
                { text: 'Recibido', value: 'Recibido', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'right' },
            ],

            meta: {},
        }
    },

    mounted() {

    },

    computed: {
        ...mapState({
            items: (state) => state.emergencia.atencion.estancias,
            alta: (state) => state.emergencia.atencion.alta,
            estanciaActual: (state) => state.emergencia.atencion.estanciaActual,
        }),

        estanciaAnterior() {
            return this.items[1] || {}
        },

        _showBtnCreate() {
            return this.items.filter(x => x.Recibido===false).length==0 && this.alta===null
        }
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create') {
                item = {
                    IdAtencion: this.estanciaActual.IdAtencion,
                    IdMedicoEnvia: this.$user().IdMedico? this.$user().IdMedico: null,
                    MedicoEnvia: this.$user().IdMedico? this.$user().ApellidosNombres: null,
                }
            }
            this.$emit('click:crud', {action, item})
        },

        updateItem({action, item }){
            if(action=='create'){
                this.items.unshift(item)
                this.$store.commit('emergencia/atencion/SET_ESTANCIA_ACTUAL', item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1)
                const ultimaEstancia = this.items.slice().sort((a, b) => b.Secuencia - a.Secuencia)[0]
                this.$store.commit('emergencia/atencion/SET_ESTANCIA_ACTUAL', ultimaEstancia)
            }
        }
    }
}
</script>

<style>

</style>
