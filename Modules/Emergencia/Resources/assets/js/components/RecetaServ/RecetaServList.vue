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
                { text: 'M', value: 'IdMedico' },
                { text: 'S', value: 'IdServicio' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Punto', value: 'PuntoCarga' },
                { text: 'Est', value: 'SecuenciaEstancia', align: 'center' },
                { text: 'Evo', value: 'IdEvolucion', align: 'center' },
                // { text: 'VM', value: 'IdVisitaMedica', align: 'center' },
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
        this.getData()
    },

    computed: {
        ...mapState({
            items: (state) => state.emergencia.atencion.recetasServ,
        }),

        filteredItems() {
            return this.items.filter((item) => {
                return this.IdEvolucion? item.IdEvolucion == this.IdEvolucion: true
            })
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
                    detalles: [],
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

        async getData() {
            this.loading = true
            const recetas =  await this.$store.dispatch('emergencia/atencion/getRecetasServ')
            this.loading = false
            // try {
            //     this.loading = true
            //     const params = {
            //         IdAtencion: this.atencion.IdAtencion,
            //         IdCuenta: this.atencion.IdCuenta,
            //         SecuenciaEstancia: this.estancia.Secuencia,
            //     }
            //     const {data} = await this.form.get('/emergencia/receta-servs', {params})
            //     this.items = data.data
            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.loading = false
            // }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdReceta==item.IdReceta)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdReceta==item.IdReceta)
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
