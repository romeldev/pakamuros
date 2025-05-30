<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <!-- <v-icon left>{{ icon }}</v-icon> -->
            <!-- {{ title }} -->
            <!-- <v-card-title class="text-center">
                <v-btn class="cqx btn-fixed" @click="clickCrud('create', null, null)" v-if="true">
                    REGISTRO DE MATERIAL QUIRÚRGICO
                </v-btn>
            </v-card-title>  -->
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-btn small icon color="primary" class="ml-1" @click="clickCrud('create', null, null)" v-if="true">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort :loading="loading">
                <template v-slot:[`item.FechaRegistro`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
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
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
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
            icon: '',
            title: 'LISTADO DE INSTRUMENTOS',
            loading: false,
            item: null,
            apiResource: '/cqx/instrumento-enfermeria',
            items: [],


            headers: [
                { text: 'Id', value: 'IdInstrumentoEnfermeria' },
                { text: 'Id Programación', value: 'IdProgramacion' },
                // { text: 'FechaRegistro', value: 'FechaRegistro' },
                { text: '', value: 'actions' },
            ],
            items: [],
            itemsLoaded: false,
            form: new Form({

            })
        }
    },

    mounted() {
        // this.getMeta()
        // console.log(" Mounted hijo ReporteAnestesiologoList");
        // console.log(" IdProgramación:", this.IdProgramacion);
        this.getData();
        // this.getData()
    },
    computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,

            //  atencion: (state) => state.cqx.atencion.atencion,
            programacion: state => state.cqx.atencion.programacion,
            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.cqx.atencion.atencion.Estancias,
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),
        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.FechaRegistro) - new Date(a.FechaRegistro));
        },

    },

    methods: {
        goReport(item) {
            console.log('Entrando a goReport:', item); // Línea de depuración

            if (!item || !item.IdInstrumentoEnfermeria) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdInstrumentoEnfermeria}/reporte`;
            console.log('Abriendo URL:', url);

            window.open(url, '_blank');
        },

        clickCrud(action = 'create', item = null, index = null) {
            //   console.log(" clickCrud ejecutado. Datos enviados:", { action, item, index });
            this.$emit('click:crud', { action, item, index });
        },

        async getData() {
            //  console.log("hola lista reporte")
            try {
                this.loading = true;
                const { data } = await axios.get(this.apiResource, {
                    params: { IdProgramacion: this.IdProgramacion },
                });

                //  console.log('Datos de InstrumentoEnfermeria:', data.data.InstrumentoEnfermeria); // Verifica los datos

                // Asigna directamente el array Anestesiologo
                this.items = data.data.InstrumentoEnfermeria || []; // 👈 Usa el array existente o uno vacío
            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {

            }
            this.$emit('click:crud', { action, item, index })
        },


        updateItem({ action }) {
            console.log("actionlist", action)
            if (action == 'create') {
                // this.items.unshift(item)
                this.getData()
            } else if (action == 'delete') {
                this.getData()
            } else if (action == 'edit') {
                // const foundIndex = this.items.findIndex(x => x.IdReporteAnestesiologo == item.IdReporteAnestesiologo)
                // this.items.splice(foundIndex, 1, item)
                this.getData()
            }
        },

    }
}
</script>

<style></style>
