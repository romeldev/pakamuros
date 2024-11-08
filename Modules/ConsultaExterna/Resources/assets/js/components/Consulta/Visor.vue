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
                <!-- Sección de Tabs -->
                <!-- <v-tabs v-model="tab" background-color="#fcb32c" dark class="pa-0">
                    <v-tab v-for="(tabItem, index) in tabs" :key="index">
                        {{ tabItem }}
                    </v-tab> -->
                <v-tabs v-model="tab" background-color="#fcb32c" dark class="pa-0 ">
                    <!-- <v-tab v-for="(tabItem, index) in tabs" :key="index" v-html="tabItem" ></v-tab> -->
                    <v-tab v-for="(tabItem, index) in tabs" :key="index" >

                        <!-- Contenedor flex para la pestaña con texto y botón -->
                        <div class="d-flex align-center">
                            <!-- Texto de la pestaña con saltos de línea -->
                            <span  v-html="tabItem"></span>

                            <!-- Si estamos en la pestaña "ID: FECHA CREACION: TIEMPO RESTANTE:", agregar el botón -->
                            <template v-if="index === 2">
                                <v-btn rounded color="primary" @click="refrescarsolicitud"
                                class="ml-4">Refrescar</v-btn>
                            </template>
                        </div>
                    </v-tab>

                    <!-- </v-tab> -->
                </v-tabs>

                <!-- Contenido de las pestañas -->
                <v-tabs-items v-model="tab">
                    <v-tab-item v-for="(content, index) in tabContents" :key="index">
                        <v-card-text>
                            <template v-if="index === 0">
                            </template>
                            <template v-if="index === 1">
                                <v-btn rounded class="ml-3 info" x-small @click="$refs.visorHistory.open()">
                                    <v-icon small left>mdi-lock-open</v-icon> Ver
                                </v-btn>
                            </template>
                            <template v-if="index === 2">
                                <!-- <v-btn rounded color="primary" @click="refrescarsolicitud">Refrescar</v-btn> -->
                                <div v-if="apiData">
                                    <p>ID: {{ apiData.id }}</p>
                                    <p>Tipo: {{ apiData.tipo }}</p>
                                    <p>Estado: {{ apiData.estado }}</p>
                                    <p>Creado: {{ apiData.created_at }}</p>
                                    <p>Expira: {{ apiData.expires_at }}</p>
                                </div>
                                <div v-else>
                                    <p>Cargando datos...</p>
                                </div>
                            </template>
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
            // tabs: ["Resumen", "Atención", "ID: FECHA CREACION: TIEMPO RESTANTE:"],
            tabs: [
                "Resumen",
                "Atención",
                "ID:<br>FECHA CREACIÓN:<br>TIEMPO RESTANTE: <br>"  // Usar <br> para los saltos de línea
            ],
            tabContents: [
                "Contenido de Resumen",
                "Contenido de Atencion",
                 "Contendio Datos"
            ],
            apiData: null,
            token: localStorage.getItem('token'),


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
        this.fetchData();
    },
    methods: {
        
        async fetchData() {
            try {
                const response = await fetch("https://dcenter.pakamuros.pe/api/interop/solicitudes", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Authorization": `Bearer ${this.token}`, // Incluye el Bearer token
                    },
                    body: JSON.stringify({
                        tipo_id: 1,
                        pac_tipo_documento_id: 1,
                        pac_numero_documento: "27661301",
                        sol_tipo_documento_id: 1,
                        sol_numero_documento: "72918104",
                        sol_ipress_codigo: "00007686",
                        sol_upss_codigo: "222500",
                        sol_tiempo: 10,
                    })
                });

                if (!response.ok) {
                    throw new Error("Error en la solicitud");
                }
                const data = await response.json();
                this.apiData = data.data; // Guarda la respuesta en apiData
            } catch (error) {
                console.error("Hubo un problema con la solicitud:", error);

            }
        },

        async refrescarsolicitud() {
            try {
                const response = await fetch("https://dcenter.pakamuros.pe/oauth/token", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        client_id: "9d5a955f-6815-4080-bc7f-e407bea04325",
                        client_secret: "Dz8fcSdR16oxJoqbmTVswgGShh1aV19TSYILaAtV",
                        grant_type: "client_credentials",
                    }),
                });

                if (!response.ok) {
                    throw new Error("Error al obtener el token");
                }

                const data = await response.json();
                this.token = data.access_token; // Almacena el token
                console.log("Token obtenido:", this.token);
                this.fetchData(); // Llama al método para obtener los datos de la API
            } catch (error) {
                console.error("Hubo un problema al obtener el token:", error);
            }
        },

        open() {
            this.dialog = true
            this.getData()
        },

        close() {
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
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
    white-space: pre-line;  /* Permite el uso de <br> */
    line-height: 1.4;  /* Ajusta la altura de línea para que el texto sea más espaciado si es necesario */
    
  }
  .v-btn:not(.v-btn--round).v-size--default {
    height: 36px;
    min-width: 64px;
    padding: 0 16px;
    left: 350px !important;
}

</style>