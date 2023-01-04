<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-btn small icon class="ml-3">
                <v-icon small @click="getData()">mdi-reload</v-icon>
            </v-btn>

            V: {{ IdVisitaMedica }}
            <v-spacer></v-spacer>

            <v-menu offset-y v-if="showBtnCreate">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn x-small color="primary"
                        v-bind="attrs"
                        v-on="on"
                        v-if="showBtnCreate"
                        rounded
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </template>

                <v-list dense>
                    <v-list-item
                        v-for="(puntoCarga, key) in puntosCarga"
                        :key="key"
                        link
                        @click="clickCrud('create', null, null, puntoCarga.value)"
                    >
                        <v-list-item-title>{{ puntoCarga.text }}</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <!-- <pre>{{ _devInfo }}</pre> -->
            <v-data-table dense
                :headers="headers"
                :items="recetas"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-btn @click="generateTicket(item)" icon small>
                        <v-icon small>mdi-receipt</v-icon>
                    </v-btn>

                    <v-btn @click="generateRecetaIndicacion(item)" icon small>
                        <v-icon small>mdi-file</v-icon>
                    </v-btn>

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
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )">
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
        puntosCarga: { type: Array, default: () => [] },

        IdAtencion: { type: Number },   //static
        IdCuenta: { type: Number }, //static
        IdTipoFinanciamiento: { type: Number }, //static

        IdMedico: { type: Number }, //dinamic
        IdServicio: { type: Number }, //dinamic
        IdVisitaMedica: { type: Number }, //dinamic
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'RECETAS Y SOLICITUDES',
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
                { text: 'VM', value: 'IdVisitaMedica', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            meta: {},

            puntos: {
                farmacia:  5,
                rayos:  21,
                ecografiaO: 23,
                ecografiaG: 20,
                tomografia: 22,
                anatomia: 3,
                patologia: 2,
                banco: 11,
                otrosCpt: 0,
            },
        }
    },

    computed: {
        showBtnCreate() {
            return !!this.IdVisitaMedica || !!this.IdServicio
        },

        _devInfo() {
            return {
                IdAtencion: this.IdAtencion,
                IdCuenta: this.IdCuenta,
                IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                IdMedico: this.IdMedico,
                IdServicio: this.IdServicio,
                IdVisitaMedica: this.IdVisitaMedica,
            }
        },

        ...mapState({
            recetas: (state) => state.emergencia.atencion.recetas,
        }),
    },

    mounted() {
        this.getData()
    },



    methods: {

        generateTicket(item) {
            const url = `/emergencia/recetas/${item.IdReceta}/ticket`
            window.open(url, '_blank')
        },

        generateRecetaIndicacion(item) {
            const url = `/emergencia/recetas/${item.IdReceta}/receta-indicacion`
            window.open(url, '_blank')
        },

        clickCrud(action='create', item=null, index=null, IdPuntoCarga=null) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: IdPuntoCarga,
                    IdCuenta: this.IdCuenta,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    detalles: [],
                    IdVisitaMedica: this.IdVisitaMedica,
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            console.log(item.create)

            this.$emit('click:crud', { action, item, index })
        },

        async getData() {

            this.loading = true
            await this.$store.dispatch('emergencia/atencion/getRecetas')
            this.loading = false

            // try {
            //     this.recetas = []
            //     this.loading = true
            //     const params = {
            //         IdAtencion: this.IdAtencion,
            //         IdVisitaMedica: this.IdVisitaMedica
            //     }
            //     const {data} = await this.form.get('/emergencia/recetas', {params})
            //     this.recetas = data.recetas.map(receta => {
            //         receta.Punto = this.getPunto(receta.IdPuntoCarga).text
            //         return receta
            //     })
            //     this.otrosCpt = data.otrosCpt

            //     this.$emit('update:recetas', this.recetas)

            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.loading = false
            // }
        },

        getPunto(IdPuntoCarga){
            return this.puntosCarga.find(p => p.value == IdPuntoCarga) || {}
        },

        updateItem({action, item, index}){
            // this.getData()
            item.Punto = this.getPunto(item.IdPuntoCarga).text
            if(action=='edit'){
                const index = this.recetas.findIndex(x => x.IdReceta==item.IdReceta)
                this.recetas.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.recetas.findIndex(x => x.IdReceta==item.IdReceta)
                this.recetas.splice(index, 1)
            }else{
                this.recetas.unshift(item)
            }

            // this.$emit('update:recetas', this.recetas)
        }
    }
}
</script>

<style>

</style>
