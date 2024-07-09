<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>

            <!-- v-if="estanciaActual.LlegoAlServicio" -->

            <v-btn color="primary"
                small text
                @click="clickCrud('create', null, null)"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaHoraOcupacion`]="{ item }" >
                    {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY hh:mm a')}}
                </template>
                <template v-slot:[`item.Cama`]="{ item }" >
                    {{ item.Cama?.Codigo }}
                </template>
                <template v-slot:[`item.LlegoAlServicio`]="{ item }" >
                    <v-icon small color="green" v-if="item.LlegoAlServicio">mdi-check-bold</v-icon>
                    <v-icon small color="red" v-else>mdi-close</v-icon>
                    <!-- <v-btn x-small color="warning" outlined v-else
                        @click="clickCrud('receive', item, index )"
                    >
                        Recibir
                    </v-btn> -->
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <!-- La ocupacion Secuencia=1 no se puede eliminar porque le pertenece a la admision -->
                    <v-btn icon small
                        @click="clickCrud('delete', item, index )"
                        v-if="item.Secuencia!=1 && index==0"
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
                { text: 'Secuencia', value: 'Secuencia', align: 'center' },
                { text: 'Fecha', value: 'FechaHoraOcupacion' },
                { text: 'Médico Envía', value: 'MedicoEnvia' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Cama', value: 'Cama' },
                { text: 'Médico Recibe', value: 'MedicoRecibe' },
                { text: 'Recibido', value: 'LlegoAlServicio', align: 'center' },
                // { text: 'DX', value: 'CodigoDiagnostico', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'right' },
            ],

            // items: [],

            meta: {},

            // IdAtencion: null,
        }
    },

    watch: {
        // atencionLoaded(value) {
        //     if(value) {
        //         this.getData()
        //     }
        // }
    },

    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            atencionLoaded: (state) => state.emergencia.atencion.atencionLoaded,
            items: (state) => state.emergencia.atencion.estancias,
        }),

        estanciaActual() {
            return this.items[0] || {}
        },

        estanciaAnterior() {
            return this.items[1] || {}
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            let config = {
                IdAtencion: this.$store.state.emergencia.atencion.IdAtencion
            }
            if(action=='create') {
                const estanciaActual = this.estanciaActual
                config.IdServicioEnvio = estanciaActual.IdServicio
            }else{
                const estanciaAnterior = this.estanciaAnterior
                config.IdServicioEnvio = estanciaAnterior.IdServicio
            }

            this.$emit('click:crud', {action, item, index, config})
        },

        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/atencion/getEstancias')
            this.loading = false
            // try {
            //     this.loading = true
            //     const params = {
            //         IdAtencion: this.IdAtencion,
            //     }
            //     const {data} = await this.form.get('/emergencia/estancias', {params})
            //     this.items = data.data

            //     this.$store.commit('emergencia/atencion/SET_ESTANCIAS', data.data)
            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.loading = false
            // }
        },

        updateItem({action, item, index}){
            // console.log({action, item, index})
            if(action=='edit' || action=='receive'){
                // const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1)
            }else{
                this.items.unshift(item)
            }
        }
    }
}
</script>

<style>

</style>
