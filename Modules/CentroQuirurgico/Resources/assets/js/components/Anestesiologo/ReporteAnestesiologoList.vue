<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left color="refcon">{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <template v-if="controlestadoabierto === 0">
                <v-btn small icon color="primary" class="ml-1" @click="clickCrud()"
                    v-if="$canItem('Contrareferencias', 'Agregar')">
                    <v-icon>mdi-plus</v-icon>
                </v-btn>
            </template>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <!-- <v-col cols="12"> -->
            <v-data-table :headers="headers" :items="items" disable-filtering disable-sort hide-default-footer
                :loading="loading" class="elevation-2 rounded mb-2 mt-2">
                <template v-slot:[`item.FechaApertura`]="{ item }">
                    {{ item.FechaApertura | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <!-- <template v-if="item.Estado === 'Abierto'"> -->
                            <template>
                                <v-list-item @click="clickCrud('show', item, index)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="clickCrud('edit', item, index)" v-if="item.Estado === 'Abierto'">
                                    <v-list-item-icon>
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Registrar</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="goReport(item)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-printer</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Reporte</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="clickCrud('delete', item, index)" v-if="item.Estado === 'Abierto'">
                                    <v-list-item-icon>
                                        <v-icon color="error">mdi-delete</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Eliminar</v-list-item-title>
                                </v-list-item>
                            </template>
                            <!-- <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteAnestesiologo">Documento</v-btn> -->
                            <!-- <v-list-item @click="clickCrud('delete', item, index)">
                                    <v-list-item-icon>
                                        <v-icon color="error">mdi-delete</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Eliminar</v-list-item-title>
                                </v-list-item> -->
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
            <!-- </v-col> -->
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {
    props: {

        IdProgramacion: {
            type: Number,
            required: true
        }


    },
    data() {
        return {
            icon: 'mdi-file-document-multiple',
            title: 'REPORTE ANESTESIOLOGÍA',
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            controlestadoabierto: null,
            controlestadocerrado: null,
            headers: [
                { text: 'ID', value: 'IdReporteAnestesiologo' },
                { text: 'Id Programación', value: 'IdProgramacion' },
                { text: 'Fecha Apertura', value: 'FechaApertura' },
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions' },
            ],
            form: new Form({
                IdReporteAnestesiologo: null,
                IdProgramacion: null,
                //  IdAtencion: null,
            }),

            items: [],
            itemsLoaded: false,
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
            sending: [],
            querying: [],
            meta: {
                estados: []
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    mounted() {
        // this.getMeta()
        // console.log(" Mounted hijo ReporteAnestesiologoList");
        // console.log(" IdProgramacion:", this.IdProgramacion);
        this.getData();
        // this.getData()
    },
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,
            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [],
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }
        }),
    },

    methods: {
        goReport(item) {
            if (!item || !item.IdReporteAnestesiologo) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporteAnestesiologo}/report`;
            window.open(url, '_blank');
        },
        clickCrud(action = 'create', item = null, index = null) {
            // console.log("item",item)
            this.$emit('click:crud', { action, item, index })
        },
        // async getData() {
        //   //  console.log("hola lista reporte")
        //     try {
        //         this.loading = true;
        //         const { data } = await axios.get(this.apiResource, {
        //             params: { IdProgramacion:this.IdProgramacion },
        //         });
        //         // console.log('Datos de Anestesiologoooooo:', data.data.Anestesiologo); // Verifica los datos
        //         this.items = data.data.Anestesiologo || []; 

        //         console.error('Error cargando datos:', error);
        //         this.$toast('error', error.message);
        //     } finally {
        //         this.loading = false;
        //     }
        // },
        async getData() {
            // console.log("hola lista reporte")
            try {
                this.loading = true;
                const { data } = await axios.get(this.apiResource, {
                    params: { IdProgramacion: this.IdProgramacion },
                });

                //  console.log('Datos de Anestesiologoooooo:', data.data.Anestesiologo); // Verifica los datos

                // Asigna directamente el array Anestesiologo
                this.items = data.data.Anestesiologo || []; // 👈 Usa el array existente o uno vacío

                // Contamos los estados "abierto" y "cerrado"
                let countAbierto = 0;
                let countCerrado = 0;

                // Iteramos sobre los items para contar los estados
                this.items.forEach(item => {
                    if (item.Estado && item.Estado.toLowerCase() === "abierto") {
                        countAbierto++;
                    } else if (item.Estado && item.Estado.toLowerCase() === "cerrado") {
                        countCerrado++;
                    }
                });

                // Asignamos los valores de los contadores a las variables de control
                this.controlestadoabierto = countAbierto;
                this.controlestadocerrado = countCerrado;

            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },



        updateItem({ action, item }) {
            // console.log("action",action)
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

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {

                }
                //  console.log('itemlist',item)
            }
            this.$emit('click:crud', { action, item, index })
        },
    }
}
</script>

<style scoped>
.input-prepend>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>
