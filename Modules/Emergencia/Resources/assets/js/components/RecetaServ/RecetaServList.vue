<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <!-- Evo: {{ IdEvolucion}} -->

            <v-menu offset-y v-if="!readMode">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn x-small color="primary"
                        v-bind="attrs"
                        v-on="on"
                        rounded
                        :loading="loadingMeta"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </template>

                <v-list dense>
                    <v-list-item
                        v-for="(puntoCarga, key) in meta.puntosCarga"
                        :key="key"
                        link
                        @click="clickCrud('create', null, null, puntoCarga)"
                    >
                        <v-list-item-title>{{ puntoCarga.text }}</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>

        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <v-data-table dense
                :headers="headers"
                :items="filteredItems"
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
                        v-html="item.Estado"
                    ></v-chip>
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
                        <v-list>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateTicket(item)">
                                <v-list-item-title>Ticket</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdEvolucion: { type: Number, default: null },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-file-outline',
            title: 'SOLICITUDES MEDICAS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Codigo', value: 'IdReceta' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Punto', value: 'PuntoCarga' },
                // { text: 'Est', value: 'SecuenciaEstancia', align: 'center' },
                // { text: 'Evo', value: 'IdEvolucion', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            // items: [],

            meta: { puntosCarga: [] },
            loadingMeta: false,

            meta: {},
        }
    },

    mounted() {
        this.getMeta()
    },

    computed: {
        ...mapState({
            recetasServ: (state) => state.emergencia.evolucion.recetasServ,
        }),

        filteredItems() {
            return this.recetasServ.filter(recetaServ =>  recetaServ.IdEvolucion == this.IdEvolucion)
        },
    },

    methods: {

        generateTicket(item) {
            window.open(`/emergencia/receta-servs/${item.IdReceta}/ticket`,'_blank');
        },

        //OK
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaRecetaProcList' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        clickCrud(action='create', item=null, index=null, puntoCarga) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: puntoCarga.value,
                    PuntoCarga: puntoCarga.text,
                    IdServicio: this.estancia.IdServicio,
                    IdMedico: this.estancia.IdMedicoRecibe,
                    IdEstado: 1,
                    Detalles: [],
                    IdCuenta: this.atencion.IdCuenta,
                    IdAtencion: this.atencion.IdAtencion,
                    SecuenciaEstancia: this.estancia.Secuencia,
                    IdEvolucion: this.IdEvolucion,
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            this.$emit('click:crud', { action, item, index })
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.recetasServ.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.recetasServ.findIndex(item => item.IdReceta == item.IdReceta && item.IdEvolucion == this.IdEvolucion)
                this.recetasServ.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.recetasServ.findIndex(item => item.IdReceta == item.IdReceta && item.IdEvolucion == this.IdEvolucion)
                this.recetasServ.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>
