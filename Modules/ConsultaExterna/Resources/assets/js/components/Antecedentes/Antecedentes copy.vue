<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="ANTECEDENTES">
            <v-icon size="26" color="#f0f8ff">mdi-timeline</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>mdi-timeline</v-icon>
                    ANTECEDENTES
                    <v-btn rounded color="info" class="ml-2 info" x-small @click="openNuevoAntecedente()">
                        <v-icon left>mdi-plus</v-icon>&nbsp;NUEVA
                    </v-btn>
                    <AntecedenteForm ref="AntecedenteForm" @submited="handleAntecedenteForm" />
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <v-col cols="4">
                            <v-card>
                                <v-card-text>
                                    <v-list dense>
                                        <!-- Item 1 -->
                                        <v-icon>mdi-account</v-icon>&nbsp;PERSONALES PATOLÓGICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon color="orange">mdi-check-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    DM tipo 2
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Sugerencias IA
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                        </v-list-item>
                                        <v-divider class="my-2"></v-divider>
                                        <!-- Item 2 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon color="orange">mdi-check-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    HTA
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Diagnóstico: 2020
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                            <v-list-item-action>
                                                <v-icon>mdi-chevron-right</v-icon>
                                            </v-list-item-action>
                                        </v-list-item>
                                        <v-divider class="my-2"></v-divider>
                                        <!-- Item 3 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon color="red">mdi-close-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    EPOC
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Diagnóstico: 2020
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                            <v-list-item-action>
                                                <v-icon>mdi-chevron-right</v-icon>
                                            </v-list-item-action>
                                        </v-list-item>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <v-col cols="4">
                            <!-- Compartimiento 2 -->
                            <v-card>
                                <v-card-text>
                                    <v-list dense>
                                        <!-- Item 1 -->
                                        <v-icon>mdi-account-group</v-icon>&nbsp;FAMILIARES
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon>mdi-account-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Padre
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Infarto de miocardio
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                        </v-list-item>

                                        <v-divider class="my-2"></v-divider>

                                        <!-- Item 2 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon>mdi-account-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Madre
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Cáncer de útero
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                        </v-list-item>
                                        <v-divider class="my-2"></v-divider>
                                        <!-- Item 3 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon>mdi-account-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Hermano
                                                </v-list-item-title>
                                                <v-list-item-subtitle>
                                                    Laucemia
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </v-list>
                                </v-card-text>
                            </v-card>

                        </v-col>

                        <v-col cols="4">
                            <v-card>
                                <v-card-text>
                                    <v-list dense>
                                        <!-- Item 1 -->
                                        <v-icon>mdi-knife</v-icon>&nbsp;QUIRÚRGICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <!-- Item 1 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon color="orange">mdi-check-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Colecistectimia 2018
                                                </v-list-item-title>
                                            </v-list-item-content>
                                        </v-list-item>
                                        <!-- Item 2 -->
                                        <v-list-item>
                                            <v-list-item-icon>
                                                <v-icon color="orange">mdi-check-circle</v-icon>
                                            </v-list-item-icon>
                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Apendicectomia 2020
                                                </v-list-item-title>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </v-list>
                                </v-card-text>
                            </v-card>

                            <!-- <v-card-text class="d-flex justify-end">
                                <v-btn rounded color="info" x-small>
                                    <v-icon right>mdi-plus</v-icon>&nbsp;NUEVA
                                </v-btn>
                            </v-card-text> -->
                        </v-col>
                        <v-col cols="4">
                            <!-- Compartimiento 2 -->
                            <v-card>
                                <v-card-text>
                                    <v-list dense>
                                        <!-- Item 1 -->
                                        <v-icon>mdi-alert</v-icon>&nbsp;ALERGIAS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-list-item>

                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    <span>Penicilina</span>
                                                </v-list-item-title>
                                                <v-list-item-title class="font-weight-medium">
                                                    <span>Leche de vaca</span>
                                                </v-list-item-title>

                                            </v-list-item-content>
                                        </v-list-item>
                                    </v-list>
                                </v-card-text>
                            </v-card>

                        </v-col>
                        <v-col cols="4">
                            <!-- Compartimiento 2 -->
                            <v-card>
                                <v-card-text>
                                    <v-list dense>
                                        <!-- Item 1 -->
                                        <v-icon>mdi-human-pregnant</v-icon>&nbsp;GINECO-OBSTÉTRICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-list-item>

                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Ginecológicos
                                                </v-list-item-title>

                                            </v-list-item-content>

                                        </v-list-item>

                                        <v-divider class="my-2"></v-divider>

                                        <!-- Item 2 -->
                                        <v-list-item>

                                            <v-list-item-content>
                                                <v-list-item-title class="font-weight-medium">
                                                    Obstétricos
                                                </v-list-item-title>

                                            </v-list-item-content>

                                        </v-list-item>


                                    </v-list>
                                </v-card-text>
                            </v-card>

                        </v-col>


                    </v-row>
                </v-card-text>

            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import AntecedenteForm from './AntecedenteForm.vue'
import { mapState } from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
    },
    components: {
        AntecedenteForm,
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'ANTECEDENTES',
            // apiResource: '/lab/orden',
            apiResource: '/externa/atencioness',
            loading: false,
            dialog: false,
            openPanels: [], // Inicialmente ningún panel expandido
            key: null, // Declarar "key" como reactiva

            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'FechaCreacion', value: 'FechaCreacion' },
                { text: 'DescripcionMedicoTratante', value: 'DescripcionMedicoTratante' },
                { text: 'NombreAreas', value: 'NombreAreas' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Resultado', value: 'Resultado' },
                { text: 'DescripcionExamenes', value: 'DescripcionExamenes' },

            ],
            emerHospi: [2, 3],
            ce: 1,
            items: [],
            loadedData: false,
        }
    },
    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            // paciente: (state) => state.cqx.atencion.data.Paciente || {},
        }),

    },

    methods: {
        openNuevoAntecedente() {
            const antecedente = {
                IdAtencion: this.atencion.IdAtencion,

            }

            this.$refs.AntecedenteForm.open(antecedente)
        },

        handleAntecedenteForm(data) {

            // Agregar evolucion al store de la atencion
            this.$store.commit('externa/atencion/ADD_ANTECEDENTE', data)

            // this.btnNav = 0

            // const config = {
            //     name: 'emer.atencion.evolucion.consulta',
            //     params: {
            //         id: data.IdAtencion,
            //         IdEvolucion: data.IdEvolucion,
            //     }
            // }
            // this.$router.replace(config)
        },


        open() {
            this.dialog = true
            if (!this.loadedData) this.getData()
        },
        togglePanel(index) {
            if (this.openPanels.includes(index)) {
                this.openPanels = this.openPanels.filter(i => i !== index);  // Cierra
            } else {
                this.openPanels = [...this.openPanels, index];  // Abre
            }
        },
        close() {
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                const { data } = await axios.get(`${this, this.apiResource}/${this.IdAtencion}/historiall`)
                this.items = data.data
                this.loadedData = true

                //await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style scoped>
.data-table>>>thead th {
    background: #124A71 !important;
}

.red--text {
    color: red !important;
}

.indigo--text {
    color: blue !important;
}

.black--text {
    color: black !important;
}

.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 4px;
}

/* Contenedor con altura fija y scroll */
.v-expansion-panel-content {
    max-height: 500px;
    overflow-y: auto;
}

/* Encabezado fijo */
.v-expansion-panel-header {
    position: sticky;
    top: 0;
    background: white;
    z-index: 2;
}
</style>
