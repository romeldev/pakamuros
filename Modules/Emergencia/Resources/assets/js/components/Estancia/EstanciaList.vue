<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn color="primary"
                small text
                @click="clickCrud('create', null, null)"
                v-if="ultimaEstancia.LlegoAlServicio"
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
                <template v-slot:[`item.LlegoAlServicio`]="{ item, index }" >
                    <v-icon small color="green" v-if="item.LlegoAlServicio">mdi-check-bold</v-icon>
                    <v-btn x-small color="warning" outlined v-else
                        @click="clickCrud('receive', item, index )"
                    >
                        Recibir
                    </v-btn>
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
export default {
    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'TRANSFERENCIAS | ESTANCIAS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Secuencia', value: 'Secuencia' },
                { text: 'Fecha', value: 'FechaHoraOcupacion' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Cama', value: 'Cama' },
                { text: 'Medico', value: 'MedicoOrdena' },
                { text: 'Medico origen', value: 'MedicoOrdenaOrigen' },
                { text: 'Llego', value: 'LlegoAlServicio', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'right' },
            ],

            items: [],

            meta: {},

            IdAtencion: null,
        }
    },

    mounted() {
        // this.getData('328586')
    },

    computed: {
        ultimaEstancia() {
            return this.items[0] || {}
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            let config = {}
            if(action=='create') {
                const ultimaEstancia = this.ultimaEstancia
                config.IdTipoServicio = ultimaEstancia.IdTipoServicio
                config.IdEspecialidad = ultimaEstancia.IdEspecialidad
                config.IdAtencion = this.IdAtencion
            }else {
                config.IdTipoServicio = item.IdTipoServicio
                config.IdEspecialidad = item.IdEspecialidad
                config.IdAtencion = this.IdAtencion
            }

            this.$emit('click:crud', {action, item, index, config})
        },

        async getData(IdAtencion) {
            this.IdAtencion = IdAtencion
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await this.form.get('/emergencia/estancias', {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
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
