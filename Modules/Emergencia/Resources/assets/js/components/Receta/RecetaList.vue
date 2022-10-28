<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-menu offset-y v-if="showBtnCreate">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn small text color="primary"
                        v-bind="attrs"
                        v-on="on"
                        v-if="showBtnCreate"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </template>

                <v-list>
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
            <v-data-table dense
                :headers="headers"
                :items="recetas"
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
                    <!-- <v-btn @click="clickCrud('delete', item, index )" icon small v-if="item.IdServicio==IdServicio">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn> -->
                    <v-btn @click="clickCrud('show', item, index )" icon small>
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                    <v-btn @click="clickCrud('edit', item, index )" icon small v-if="item.IdServicio==IdServicio">
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        puntosCarga: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'RECETAS Y SOLICITUDES',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Codigo', value: 'IdReceta' },
                { text: 'M', value: 'IdMedico' },
                { text: 'S', value: 'IdServicio' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Punto', value: 'Punto' },
                { text: '', value: 'actions', width: 100, align: 'left' },
            ],

            recetas: [],
            otrosCpt: [],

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
                rayos: 21,
                otrosCpt: 0,
            },
        }
    },

    computed: {
        showBtnCreate() {
            return !!this.IdServicio
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null, IdPunto=null) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPunto: IdPunto,
                    IdCuenta: this.IdCuenta,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    detalles: [],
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
                    IdAtencion: this.IdAtencion,
                    IdCuenta: this.IdCuenta,
                }
                const {data} = await this.form.get('/emergencia/recetas', {params})
                this.recetas = data.recetas.map(receta => {
                    const punto = this.puntosCarga.find(p => p.value == receta.IdPunto) || {}
                    receta.Punto = punto.text
                    return receta
                })
                this.otrosCpt = data.otrosCpt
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
                this.items.push(item)
            }
        }
    }
}
</script>

<style>

</style>
