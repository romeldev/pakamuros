<template>


    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <template>
                <!-- <v-btn rounded class="ml-3" x-small color="green" dark @click="clickCrud('create')" 
             >
                    <v-icon  left>mdi-plus</v-icon> Nuevo
                </v-btn> -->
            </template>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table :headers="headers" dense :items="items" :items-per-page="5" density="compact" item-key="name"
                class="elevation-1">
                <template v-slot:[`item.FechaApertura`]="{ item }">

                    {{ formatFecha(item.FechaApertura) }}
                </template>
                <template v-slot:[`item.FechaCierre`]="{ item }">

                    {{ formatFecha(item.FechaCierre) }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <template>
                                <v-list-item @click="clickCrud('show', item, index)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>

                                <v-list-item @click="clickCrud('edit', item, index)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Editar</v-list-item-title>
                                </v-list-item>


                                <v-list-item @click="clickCrud('delete', item, index)">
                                    <v-list-item-icon>
                                        <v-icon color="error">mdi-delete</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Eliminar</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="goReport(item)">
                                <v-list-item-icon>
                                    <v-icon>mdi-printer</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Reporte</v-list-item-title>
                            </v-list-item>
                            </template>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>
<script>
import moment from "moment";
import { mapState } from 'vuex'

export default {
    props: {

        IdProgramacion: {
            type: Number,
            required: true
        }


    },

    components: {
    },

    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'REPORTES CHEQUEO PRE OPERATORIO Y LVCS',
            loading: false,
            apiResource: '/cqx/reportes-chequeos-pre-sop',
            estanciasX: [],

            headers: [
                { text: 'ID', value: 'IdReporte' },
                { text: 'Id Programación', value: 'IdProgramacion' },
                { text: 'Tipo', value: 'Tipo' },
                { text: 'Acciones', value: 'actions' },

            ],
            items: [],
            itemsLoaded: false,
            form: new Form({
            })
        }
    },

    mounted() {
        // this.getMeta()
        // console.log("🧩 Mounted hijo ReporteAnestesiologoList");
        // console.log("👉 IdProgramacion:", this.IdProgramacion);
        this.getData();
       // this.getData()
    },
    computed: {
        ...mapState({

            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),



    },

    methods: {
        // formatFecha(fecha) {
        //     console.log("hola fecha");
        //     return moment(fecha).format('DD/MM/YYYY HH:mm');
        // },
        goReport(item) {
            console.log('Entrando a goReport:', item); // Línea de depuración

            if (!item || !item.IdReporte) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporte}/reporte`;
            console.log('Abriendo URL:', url);

            window.open(url, '_blank');
        },
        clickCrud(action = 'create', item = null, index = null) {


            if (action == "edit") {

                // console.log("hola edit")
                // console.log("item", item)
            }


            if (action == "show") {
                // console.log("hola edit")
                // console.log("item", item)

            }

            if (action == "delete") {
                // console.log("hola edit")
                // console.log("item", item)

            }


            this.$emit('click:crud', { action, item, index })
        },

        formatFecha(fecha) {
            if (!fecha) {
                return '';
            }
           // console.log("hola fecha");
            return moment(fecha).format('DD/MM/YYYY HH:mm');
        },
        async getData() {
          //  console.log("hola lista reporte")
            try {
                this.loading = true;
                const { data } = await axios.get(this.apiResource, {
                    params: { IdProgramacion:this.IdProgramacion },
                });

                // Asigna directamente el array Anestesiologo
                this.items = data.data.ChequeoPreSop || []; // 👈 Usa el array existente o uno vacío
            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud', { action, item, index })
        },
        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
                this.$emit('submited', { item: item, action: action })
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdReporte == item.IdReporte)
                this.items.splice(foundIndex, 1)
                this.$emit('submited', { item: item, action: action })
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdReporte == item.IdReporte)
                this.items.splice(foundIndex, 1, item)
            }
        },




    }
}
</script>
<style></style>
