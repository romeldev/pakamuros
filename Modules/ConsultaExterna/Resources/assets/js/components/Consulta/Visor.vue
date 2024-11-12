<template>
    <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>

            <v-card-text class="pt-3 pa-0">



                <v-tabs v-model="tab" background-color="#fcb32c" dark class="pa-0">
                    <!-- Tab 1: Resumen -->
                    <v-tab>
                        <div class="d-flex align-center">
                            <span>Resumen</span>
                        </div>
                    </v-tab>

                    <!-- Tab 2: Atención -->
                    <v-tab>
                        <div class="d-flex align-center">
                            <span>Atención</span>
                        </div>
                    </v-tab>

                    <!-- Tab 3: ID, FECHA CREACIÓN, TIEMPO RESTANTE -->
                    <v-tab>
                        <div class="d-flex  ">
                            <!-- Uso de `dynamicTabTitle` sin paréntesis para que Vue lo trate como computed -->
                            <span v-html="dynamicTabContent" class="no-wrap align-left"></span>

                        </div>
                    </v-tab>

                </v-tabs>

                <!-- Contenido de las pestañas -->
                <v-tabs-items v-model="tab">
                    <!-- Contenido Tab 1: Resumen -->
                    <v-tab-item>
                        <v-card-text>
                            <p>Contenido de Resumen</p>
                        </v-card-text>
                    </v-tab-item>

                    <!-- Contenido Tab 2: Atención -->
                    <v-tab-item>
                        <v-card-text>
                            <v-btn rounded class="ml-3 info" x-small @click="$refs.visorHistory.open()">
                                <v-icon small left>mdi-lock-open</v-icon> Ver
                            </v-btn>
                        </v-card-text>
                    </v-tab-item>

                    <!-- Contenido Tab 3: ID, FECHA CREACIÓN, TIEMPO RESTANTE -->
                    <v-tab-item>
                        <v-card-text>
                            <div v-if="apiData">
                                <p>ID: {{ apiData.id }}</p>
                                <p>Tipo: {{ apiData.tipo }}</p>
                                <p>Estado: {{ apiData.estado }}</p>
                                <p>Creado: {{ apiData.created_at }}</p>
                                <p>Expira: {{ apiData.expires_at }}</p>
                                <p>Fecha HOra: {{ apiData.fecha_hora }}</p>
                            </div>
                            <div v-else>
                                <p>Cargando datos...</p>
                            </div>
                        </v-card-text>
                    </v-tab-item>
                </v-tabs-items>

            </v-card-text>

            <VisorHistory ref="visorHistory" />

        </v-card>

    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import VisorHistory from './VisorHistory.vue'

export default {
    components: {
        VisorHistory
    },

    data() {
        return {
            icon: 'mdi-eye',
            title: 'VISOR DATOS PACIENTE ',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,
            tab: 0, // Inicia en la primera pestaña
            documento_paciente: null,
            documento_medico: null,
            apiData: null,
            token: localStorage.getItem('token'),
            dynamicTabContent: "ID: <br>FECHA CREACIÓN: <br>TIEMPO RESTANTE: <br>", // Valor inicial


            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'FECHA', value: 'FechaHoraIngreso' },
                { text: 'MÉDICO', value: 'MedicoIngreso' },
                { text: 'SERVICIO', value: 'ServicioIngreso' },
                { text: 'EDAD', value: 'Edad' },
                { text: 'PRESION', value: 'Triaje.Presion' },
                { text: 'TALLA', value: 'Triaje.Talla' },
                { text: 'TEMP', value: 'Triaje.Temp' },
                { text: 'PESO', value: 'Triaje.Peso' },
                { text: 'PULSO', value: 'Triaje.Pulso' },
                { text: 'FR', value: 'Triaje.Fr' },
                { text: 'FC', value: 'Triaje.Fc' },
                { text: 'OBS', value: 'Observacion' },
            ],
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            items: (state) => state.externa.atencion.historial,
        }),
        formattedTabs() {
            return this.tabs.map(tab => {
                if (tab === "ID: FECHA CREACION: TIEMPO RESTANTE:") {
                    return tab.replace(/ /g, '<br>');  // Reemplazar espacios con <br>
                }
                return tab;
            });
        },
    },
    mounted() {
        this.refrescarsolicitud();
    },
    methods: {
        // async fetchData() {
        //     try {
        //         const response = await fetch("https://dcenter.pakamuros.pe/api/interop/solicitudes", {
        //             method: "POST",
        //             headers: {
        //                 "Content-Type": "application/json",
        //                 "Authorization": `Bearer ${this.token}`, // Incluye el Bearer token
        //             },
        //             body: JSON.stringify({
        //                 tipo_id: 1,
        //                 pac_tipo_documento_id: 1,
        //                 pac_numero_documento: "27661301",
        //                 sol_tipo_documento_id: 1,
        //                 sol_numero_documento: "72918104",
        //                 sol_ipress_codigo: "00007686",
        //                 sol_upss_codigo: "222500",
        //                 sol_tiempo: 10,
        //             })
        //         });

        //         if (!response.ok) {
        //             throw new Error("Error en la solicitud");
        //         }
        //         const data = await response.json();
        //         this.apiData = data.data; // Guarda la respuesta en apiData
        //     } catch (error) {
        //         console.error("Hubo un problema con la solicitud:", error);

        //     }
        // },

        async refrescarsolicitud() {


            try {
               
                this.loading = true;
                const response = await axios.post('/externa/datos-api');
                // Obtén el token de la respuesta
                const data = response.data;

                // Almacena el token en localStorage y en this.token
                localStorage.setItem('token', data.token);
                this.token = data.token; // Asigna el token a this.token

                console.log("Token obtenido:", this.token);
                this.generarSolicitud();
                // this.generarSolicitudAtencion();

            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
            } finally {
                this.loading = false;
            }



        },

        open(NroDocumentoPaciente, NroDocumentoMedico) {

            console.log(NroDocumentoPaciente, NroDocumentoMedico)
            this.documento_paciente = NroDocumentoPaciente
            this.documento_medico = NroDocumentoMedico
            this.dialog = true
            this.getData()
        },

        close() {
            this.dialog = false
        },
        async getData() {
            try {


                this.loading = true;
                const response = await axios.post('/externa/datos-api');
                // Obtén el token de la respuesta
                const data = response.data;

                // Almacena el token en localStorage y en this.token
                localStorage.setItem('token', data.token);
                this.token = data.token; // Asigna el token a this.token

                // console.log("Token obtenido:", this.token);
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
            } finally {
                this.loading = false;
            }
        },
        async generarSolicitud() {
            try {
                localStorage.removeItem('idsolicitud')
                 this.loading = true;

                const response = await axios.post('/externa/datos-solicitud', {
                    token: this.token,
                    pac_numero_documento: this.documento_paciente,
                    sol_numero_documento: this.documento_medico,
                });
                const data = response.data;
                this.apiData = data.data;
                console.log('apiData', this.apiData)
                console.log('data', data.data)
                localStorage.setItem('idsolicitud',data.data.id)

                if (this.apiData) {
                    this.dynamicTabContent = `ID: ${this.apiData.id} <br>FECHA CREACION:  ${this.apiData.created_at} <br>TIEMPO REESTANTE:  ${this.apiData.expires_at}`;

                }

                console.log('response', data); // Muestra el contenido de la respuesta en la consola

            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async generarSolicitudAtencion() {
            try {
                this.loading = true;
                const response = await axios.post('/externa/datos-antencion', {
                    token: this.token,
                });
                const data = response.data;
                this.apiData = data.data;

                console.log('apiData', this.apiData)
                console.log('data', data.data)

                // Aquí asigna los datos específicos a propiedades del componente si es necesario
                // this.anamnesis = this.apiData.anamnesis || {};
                // this.antecedentes = this.apiData.antecedentes || {};
                // this.signosVitales = this.apiData.signos_vitales || {};
                // this.observaciones =    this.apiData.observaciones
                // this.codigo_asegurado = this.apiData.codigo_asegurado
                // this.examenFisico = this.apiData.examen_fisico || {};

            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        },


        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },
    }
}
</script>

<style scoped>
::v-deep .v-tabs-bar {
    border-radius: inherit !important;
    height: 70px !important;
}

.v-tab {
    white-space: pre-line;
    /* Permite el uso de <br> */
    line-height: 1.4;
    /* Ajusta la altura de línea para que el texto sea más espaciado si es necesario */

}

.v-btn:not(.v-btn--round).v-size--default {
    height: 36px;
    min-width: 64px;
    padding: 0 16px;
    left: 350px !important;
}

.no-wrap {
    white-space: nowrap;
    text-align-last: left;
}
</style>