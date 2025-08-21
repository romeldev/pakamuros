<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1 mr-1">{{ title }} [{{ SesionActual }}]</b> 
                <!-- {{ IdAtencion }} -->
                <v-spacer></v-spacer>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="px-0 py-0" v-if="items.length > 0">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-pagination
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.Fecha`]="{ item }" >
                            {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Paciente`]="{ item }">
                            {{ item.Paciente | capitalize }}
                        </template>

                        <template v-slot:[`item.Medico`]="{ item }">
                            {{ item.Medico | capitalize }}
                        </template>

                        <template v-slot:[`item.EstadoText`]="{ item }" >
                            <v-chip x-small v-if="item.EstadoText=='FINALIZADO'" color="success">{{ item.EstadoText }}</v-chip>
                            <v-chip x-small v-else>{{ item.EstadoText }}</v-chip>
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuentaColor"
                            >{{item.EstadoCuenta}}</v-chip>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn x-small rounded outlined
                                color="info"
                                @click="$refs.TerapiaSessiones.open(item)"
                            >
                                Sesiones
                            </v-btn>
                        </template>
                    </v-data-table>
            <TerapiaSessiones ref="TerapiaSessiones" :action="'edit'" @closed="onClosedTerapiaSesiones" :IdAtencion="IdAtencion" @submited="handleTerapiaSesiones" />
            </v-card-text>
        </v-card>
    </div>
</template>
<script>
import {mapState} from 'vuex'
import TerapiaSessiones from './TerapiaSessiones.vue'

export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
        IdCuentaAsociada: { type: Number },
        IdOrdenAsociada: { type: Number },
        SesionActual: { type: Number },
    },
    components: {
        TerapiaSessiones
    },
    data() {
        return {
            icon: 'mdi-account-injury',
            title: 'TERAPIA',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            apiResource: '/rehabilitacion/ordenes/terapiasNuevo',

            form: new Form({
                // page: 1,
            }),

            headers: [
                { text: 'N° Orden', value: 'IdOrdenTerapia', align: 'center' },
                { text: 'N° Cuenta Asociada', value: 'IdAtencion', align: 'center' },
                { text: 'Fecha Registro', value: 'Fecha', align: 'center' },
                { text: 'Terapia', value: 'Terapia', align: 'center' },
                { text: 'Progreso', value: 'Progreso', align: 'center' },
                { text: 'Estado', value: 'EstadoText', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                // { text: 'Profesional de la Salud', value: 'Medico' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            items: [],
            totalItems: 0,

            meta: { servicios: [] },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1)
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        onClosedTerapiaSesiones({ changed }) {
            if (changed) {
                this.getData()
            }
        },
        handleTerapiaSesiones({action, item}) {
            // console.log('handleTerapiaSesiones', data)
            if(action == 'edit') {
                const index = this.items.findIndex(x => x.IdOrdenTerapia == item.IdOrdenTerapia)
                this.getData()
            }
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage=true) {

            if (!this.IdOrdenAsociada) {
                this.items = [];
                return;
            }

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    IdOrdenAsociada: this.IdOrdenAsociada,
                    // IdCuentaAsociada: this.IdCuentaAsociada
                    // itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                // this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
