<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn @click="$refs.SignosVitalesGrafica.open()" x-small class="ml-3" color="warning" text>
                <v-icon left>mdi-chart-line</v-icon> Grafica
            </v-btn> -->
            <v-btn class="ml-1" small icon color="primary"
                @click="clickCrud('create')"
                v-if="!readMode"
                :disabled="!itemsLoaded"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="_sortedItems"
                disable-filtering
                disable-sort
                :loading="loading"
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
                { text: 'ID', value: 'IdSignoVital' },
                { text: 'F. Registro', value: 'Fecha' },
                { text: 'Temperatura', value: 'Temp' },
                { text: 'Presión', value: 'Presion' },
                { text: 'Pulso', value: 'Pulso' },
                { text: 'Fc', value: 'Fc' },
                { text: 'Fr', value: 'Fr' },
                { text: 'Sato2', value: 'Sato2' },
                { text: 'Peso', value: 'Peso' },
                { text: 'Talla', value: 'Talla' },
                { text: 'Usuario', value: 'Usuario' },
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
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = [...this.items].sort( (a, b) => b.IdSignoVital - a.IdSignoVital)[0] || { IdAtencion: this.IdAtencion }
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
                    IdAtencion: this.IdAtencion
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
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSignoVital == item.IdSignoVital)
                this.items.splice(foundIndex, 1)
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
