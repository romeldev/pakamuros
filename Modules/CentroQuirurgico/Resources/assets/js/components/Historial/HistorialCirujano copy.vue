<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="HISTORIAL DE ATENCIONES">
            <v-icon size="32" color="#f0f8ff">mdi-knife</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
                    <b>{{ title }}</b>
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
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
                                    <template v-if="item.Estado === 'Abierto'">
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
                                            <v-list-item-title>Registrar</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="goReport(item)">
                                            <v-list-item-icon>
                                                <v-icon>mdi-printer</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-title>Reporte</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('delete', item, index)">
                                            <v-list-item-icon>
                                                <v-icon color="error">mdi-delete</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-title>Eliminar</v-list-item-title>
                                        </v-list-item>
                                    </template>
                                    <!-- <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteCirujano">Documento</v-btn> -->

                                </v-list>
                            </v-menu>
                        </template>
                    </v-data-table>
                    <!-- </v-col> -->
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
export default {
    props: {
          atencion: {
            type: Object,
            required: true,
        },
        IdAtencion: { type: Number },
        IdProgramacion: {
            type: Number,
            required: true
        }
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'HISTORIAL DE REPORTE CIRUJANO',
            apiResource: '/cqx/reporte-cirujano',
            loading: false,
            dialog: false,

            headers: [
                { text: 'ID', value: 'IdReporteCirujano' },
                { text: 'Id Programación', value: 'IdProgramacion' },
                { text: 'Fecha Apertura', value: 'FechaApertura' },
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions' },
            ],
            form: new Form({
                IdReporteCirujano: null,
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
        //   console.log("🆔 atencion:", this.atencion);
        this.$nextTick(() => {
             console.log('anestesiologopadre', this.atencion);
            if (this.atencion.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx
            }
            this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            //console.log(' Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
    },
        computed: {
        ...mapState({
             atencion: (state) => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,

            reporteCirujano: state => state.cqx.atencion.reporteCirujano,

            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,

            // atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }

        }),
        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        signosVitales() {
            //  console.log("🔁 Usando evolución actual:", this.evolucionActual);
            return this.evolucionActual?.SignoVital || null;
        },

    },



    methods: {

        open() {
            this.dialog = true
            if (!this.loadedData) this.getData()
        },

        close() {
            this.dialog = false
        },
        goReport(item) {
            if (!item || !item.IdReporteCirujano) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporteCirujano}/report`;
            window.open(url, '_blank');
        },
    
        async getData() {
                console.log("🟢 Entrando a getData con IdProgramacion:", this.IdProgramacion);

            try {
                this.loading = true;
                const { data } = await axios.get(this.apiResource, {
                    params: { IdProgramacion: this.IdProgramacion },
                });
                console.log('Respuesta completa de la API:', data);
                this.items = data.data.Cirujano || [];
            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },
        updateItem({ action, item }) {
            //  console.log("action",action)
            if (action == 'create') {
                // this.items.unshift(item)
                this.getData()
            } else if (action == 'delete') {
                this.getData()
            } else if (action == 'edit') {
                // const foundIndex = this.items.findIndex(x => x.IdReporteCirujano == item.IdReporteCirujano)
                // this.items.splice(foundIndex, 1, item)
                this.getData()
            }
        },

  
        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        printEpicrisis(IdAtencion) {
            const url = `/emergencia/atenciones/${IdAtencion}/epicrisis`
            window.open(url, '_blank');
        },
    }
}
</script>

<style scoped>
.data-table>>>thead th {
    background: #124A71 !important;
}

.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 2px;
}
</style>
