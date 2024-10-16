<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>

            <v-menu offset-y v-if="!readMode">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn x-small color="primary"
                        v-bind="attrs"
                        v-on="on"
                        rounded
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </template>

                <v-list dense>
                    <v-list-item
                        v-for="(puntoCarga, key) in puntosOrdenesMedicas"
                        :key="key"
                        link
                        @click="clickCrud('create', null, null, puntoCarga)"
                    >
                        <v-list-item-title>{{ puntoCarga.text }}</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
            <v-btn rounded class="ml-3 info" x-small
                @click="$refs.solicitudHistory.open()"
                v-if="existeHistorial"
            >
                <v-icon small left>mdi-timeline</v-icon> Historial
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
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small outlined
                        :color="item.EstadoColor"
                    >{{item.Estado}}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaTicket(item)">
                                <v-list-item-title class="purple--text">
                                    <v-icon small class="purple--text" left>mdi-file</v-icon>
                                    Ticket
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
        <SolicitudHistory :evoluciones="evoluciones" :IdEvolucion="IdEvolucion" ref="solicitudHistory"/>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import SolicitudHistory from './SolicitudHistory.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdMedico: { type: Number, default: null },

        SecuenciaEstancia: { type: Number, default: null },
        IdEvolucion: { type: Number, default: null },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        evoluciones: { type: Array, default: () => [] },
    },

    components:{
        SolicitudHistory
    },

    data() {
        return {
            icon: 'mdi-ab-testing',
            title: 'SOLICITUDES MEDICAS',
            apiResource: '/common/receta-servs',

            form: new Form({

            }),

            headers: [
                { text: 'Código', value: 'IdReceta' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Punto Carga', value: 'PuntoCarga' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),

        existeHistorial(){
            return this.evoluciones.some(item => item.RecetasServ.length > 0)
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null, puntoCarga) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: puntoCarga.value,
                    PuntoCarga: puntoCarga.text,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    Detalles: [],
                    IdCuenta: this.atencion.IdCuenta,
                    IdAtencion: this.atencion.IdAtencion,
                    SecuenciaEstancia: this.SecuenciaEstancia,
                    IdEvolucion: this.IdEvolucion,
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            this.$emit('click:crud', { action, item, index })
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.atencion.IdAtencion,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.loading = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            }
        },

        generaTicket(item) {
            window.open(`/common/receta-servs/${item.IdReceta}/ticket`,'_blank');
        },

    }
}
</script>

<style scoped>
</style>
