<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn @click="$refs.SignosVitalesGrafica.open()" x-small class="ml-3" color="warning" text>
                <v-icon left>mdi-chart-line</v-icon> Grafica
            </v-btn> -->

            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode && !tieneAlta"
                :disabled="!itemsLoaded"
            >
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="_sortedItems"
                disable-filtering
                disable-sort
                disable-pagination
                :loading="loading"
                hide-default-footer
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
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
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode" :disabled="item.IdUsuario != $user().IdEmpleado">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode" :disabled="item.IdUsuario != $user().IdEmpleado">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>

        <SignosVitalesGrafica ref="SignosVitalesGrafica" :IdAtencion="IdAtencion" />
    </v-card>
</template>

<script>
import SignosVitalesGrafica from './SignosVitalesGrafica.vue'
import {mapState} from 'vuex'
export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        SignosVitalesGrafica,
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'SIGNOS VITALES',
            loading: false,
            apiResource: `/enfermeria/signos-vitales`,

            headers: [
                { text: 'ID', value: 'IdSignoVital', align: 'center' },
                { text: 'F. Registro', value: 'Fecha', align: 'center' },
                { text: 'Temp', value: 'Temp', align: 'center' },
                { text: 'Presión', value: 'Presion', align: 'center' },
                { text: 'Pulso', value: 'Pulso', align: 'center' },
                { text: 'Fc', value: 'Fc', align: 'center' },
                { text: 'Fr', value: 'Fr', align: 'center' },
                { text: 'Sat. O2', value: 'Sato2', align: 'center' },
                { text: 'Peso', value: 'Peso', align: 'center' },
                { text: 'Talla', value: 'Talla', align: 'center' },
                { text: 'Pab', value: 'Pab', align: 'center' },
                { text: 'Consultorio', value: 'Servicio', align: 'center' },
                { text: 'Usuario', value: 'Usuario', align: 'center' },
                // { text: 'Evolucion', value: 'IdEvolucion' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsLoaded: false,

            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
        // this.$nextTick(() => {
        //     this.$refs.SignosVitalesGrafica.open()
        // })


    },

    computed: {
        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.Fecha) - new Date(a.Fecha));
        },

        tieneAlta(){
            return this.Atencion.TieneAlta
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = [...this.items].filter(sv => sv.IdAtencion == this.IdAtencion).sort( (a, b) => b.IdSignoVital - a.IdSignoVital)[0] || { IdAtencion: this.IdAtencion }
                // item = {
                //     IdAtencion: this.IdAtencion,
                //     Sato2: this.IdAtencion,
                //     Talla: this.IdAtencion,
                // }
            }

            const ingreso = {
                IdTipoEdad: this.Atencion.IdTipoEdad,
                Edad: this.Atencion.Edad,
                IdTipoSexo: this.Atencion.Paciente.IdTipoSexo
            }

            this.$emit('click:crud', {action, item, index, ingreso})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.itemsLoaded = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
                this.$emit('submited', { item: item, action : action })
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSignoVital == item.IdSignoVital)
                this.items.splice(foundIndex, 1)
                this.$emit('submited', { item: item, action : action })
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSignoVital == item.IdSignoVital)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>
