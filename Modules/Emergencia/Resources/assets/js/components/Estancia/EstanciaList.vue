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
                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro? $moment(item.FechaRegistro).format('DD/MM/YYYY HH:mm'): ''}}
                </template>
                <template v-slot:[`item.Cama`]="{ item }" >
                    {{ item.Cama?.Codigo }}
                </template>
                <template v-slot:[`item.Recibido`]="{ item }" >
                    <v-icon small color="green" v-if="item.Recibido">mdi-check-bold</v-icon>
                    <v-icon small color="red" v-else>mdi-close</v-icon>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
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
