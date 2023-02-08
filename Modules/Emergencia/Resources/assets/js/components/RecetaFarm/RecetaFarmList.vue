<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <!-- Evo: {{IdEvolucion}} -->

            <v-btn x-small color="primary"
                rounded
                @click="clickCrud('create', null, null)"
                v-if="!readMode"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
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
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaTicket(item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-receipt</v-icon>
                                    Ticket
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaPrescripcion(item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-book-open-outline</v-icon>
                                    Prescripción
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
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
        IdEvolucion: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-file-outline',
            title: 'RECETAS - MEDICAMENTOS',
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
                // { text: 'VM', value: 'IdVisitaMedica', align: 'center' },
                { text: 'Est', value: 'SecuenciaEstancia', align: 'center' },
                { text: 'Evo', value: 'IdEvolucion', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            // items: [],
        }
    },

    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            items: (state) => state.emergencia.atencion.recetasFarm,
        }),

        filteredItems() {
            return this.items.filter((item) => {
                return this.IdEvolucion? item.IdEvolucion == this.IdEvolucion: true
            })
        },
    },

    methods: {

        clickCrud(action='create', item=null, index=null, puntoCarga) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: 5,
                    PuntoCarga: 'Farmacia',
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
            const recetas =  await this.$store.dispatch('emergencia/atencion/getRecetasFarm')
            this.loading = false
            // try {
            //     this.loading = true
            //     const params = {
            //         IdAtencion: this.atencion.IdAtencion,
            //         IdCuenta: this.atencion.IdCuenta,
            //         SecuenciaEstancia: this.estancia.Secuencia,
            //     }
            //     const {data} = await this.form.get('/emergencia/receta-farms', {params})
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
        },

        generaTicket(item) {
            window.open(`/emergencia/receta-farms/${item.IdReceta}/ticket`,'_blank');
        },

        generaPrescripcion(item) {
            window.open(`/emergencia/receta-farms/${item.IdReceta}/prescripcion`,'_blank');
        },
    }
}
</script>

<style>

</style>
