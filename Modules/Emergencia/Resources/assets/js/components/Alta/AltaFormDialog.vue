<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">


            <v-app-bar
                absolute
                color="#6A76AB"
                dark
            >
                <template v-slot:img="{ props }">
                    <v-img
                    v-bind="props"
                    gradient="to top right, rgba(100,115,201,.7), rgba(25,32,72,.7)"
                    ></v-img>
                </template>
                <v-icon left>{{icon}}</v-icon>
                <v-app-bar-title>{{title}}</v-app-bar-title>

                <v-spacer></v-spacer>


                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>

                <template v-slot:extension>
                    <v-tabs
                        v-model="tab"
                        show-arrows
                        align-with-title
                    >
                        <v-tab href="#tab-egreso">
                            3.1 Egreso
                        </v-tab>
                        <!-- <v-tab href="#tab-complicaciones">
                            3.2 Complicaciones
                        </v-tab>
                        <v-tab href="#tab-nacimientos">
                            3.3 Nacimientos
                        </v-tab>
                        <v-tab href="#tab-mortalidad">
                            3.4 Mortalidad
                        </v-tab> -->
                    </v-tabs>

                </template>
            </v-app-bar>


            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>

                <v-tabs
                    v-model="tab"
                    background-color="info"
                    dark
                    show-arrows
                >
                    <v-tab href="#tab-egreso">
                        3.1 Egreso
                    </v-tab>
                    <v-tab href="#tab-complicaciones">
                        3.2 Complicaciones
                    </v-tab>
                    <v-tab href="#tab-nacimientos">
                        3.3 Nacimientos
                    </v-tab>
                    <v-tab href="#tab-mortalidad">
                        3.4 Mortalidad
                    </v-tab>
                </v-tabs>
            </v-card-title>

            <v-card-text>
                <v-tabs-items v-model="tab" class="pt-5">
                    <v-tab-item value="tab-egreso" eager>
                        <v-row>
                            <!-- Atencion 1 -->
                            <v-col cols="12" sm="6">
                                <v-row>
                                    <!-- IdDestinoAtencion -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.destinosAtencion"
                                            item-text="text2"
                                            :label="`Destino ${this.form.IdDestinoAtencion || ''}`"
                                            v-model="form.IdDestinoAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdDestinoAtencion')"
                                            :error-messages="form.errors.get('IdDestinoAtencion')"

                                            @change="changeDestinoAtencion"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdServicioEgreso -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="serviciosPorTipo"
                                            :label="`Servicio egreso ${form.IdServicioEgreso || ''}`"
                                            v-model="form.IdServicioEgreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioEgreso')"
                                            :error-messages="form.errors.get('IdServicioEgreso')"
                                            :disabled="false"
                                            clearable
                                        ></v-select>
                                    </v-col>
                                    <!-- FechaHoraEgreso -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            type="datetime-local"
                                            label="Fecha Alta"
                                            v-model="form.FechaHoraEgreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaHoraEgreso')"
                                            :error-messages="form.errors.get('FechaHoraEgreso')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdMedicoEgreso -->
                                    <v-col cols="12">
                                        <v-autocomplete dense outlined
                                            :items="medicosPorServicio"
                                            :label="`Medico Egreso (${medicosPorServicio.length})`"
                                            v-model="form.IdMedicoEgreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoEgreso')"
                                            :error-messages="form.errors.get('IdMedicoEgreso')"
                                        ></v-autocomplete>
                                    </v-col>
                                </v-row>
                            </v-col>
                            <!-- Atencion 2 -->
                            <v-col cols="12" sm="6">
                                <v-row>
                                    <!-- IdTipoAlta -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.tiposAlta"
                                            item-text="text2"
                                            label="Tipo Alta"
                                            v-model="form.IdTipoAlta"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoAlta')"
                                            :error-messages="form.errors.get('IdTipoAlta')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdCamaEgreso -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            label="Cama Egreso"
                                            v-model="form.IdCamaEgreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCamaEgreso')"
                                            :error-messages="form.errors.get('IdCamaEgreso')"
                                            :disabled="requiereCama"
                                        ></v-select>
                                    </v-col>
                                    <!-- NroActaDef -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="N° Acta Def."
                                            v-model="form.NroActaDef"
                                            hide-details="auto"
                                            :error="form.errors.has('NroActaDef')"
                                            :error-messages="form.errors.get('NroActaDef')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdCondicionAlta -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.condicionesAlta"
                                            item-text="text2"
                                            label="Condicion Alta"
                                            v-model="form.IdCondicionAlta"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCondicionAlta')"
                                            :error-messages="form.errors.get('IdCondicionAlta')"
                                        ></v-select>
                                    </v-col>
                                    <!-- FechaHoraEgresoAdm -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            type="datetime-local"
                                            label="Fecha alta adm."
                                            v-model="form.FechaHoraEgresoAdm"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaHoraEgresoAdm')"
                                            :error-messages="form.errors.get('FechaHoraEgresoAdm')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-col>
                            <!-- Pronostico -->
                            <v-col cols="12">
                                <v-textarea dense rows="2" outlined
                                    label="Pronostico y Evolucion"
                                    v-model="form.Pronostico"
                                    hide-details="auto"
                                    :error="form.errors.has('Pronostico')"
                                    :error-messages="form.errors.get('Pronostico')"
                                ></v-textarea>
                            </v-col>
                            <!-- Recomendaciones y Tratamiento -->
                            <v-col cols="12">
                                <v-textarea dense rows="2" outlined
                                    label="Recomendaciones y Tratamiento"
                                    v-model="form.RecomendacionesyTratamiento"
                                    hide-details="auto"
                                    :error="form.errors.has('RecomendacionesyTratamiento')"
                                    :error-messages="form.errors.get('RecomendacionesyTratamiento')"
                                ></v-textarea>
                            </v-col>
                            <!-- EnfermedadActual -->
                            <v-col cols="12">
                                <v-textarea dense rows="2" outlined
                                    label="Resumen Enfermedad Actual"
                                    v-model="form.EnfermedadActual"
                                    hide-details="auto"
                                    :error="form.errors.has('EnfermedadActual')"
                                    :error-messages="form.errors.get('EnfermedadActual')"
                                ></v-textarea>
                            </v-col>

                            <!-- Referencia Destino -->
                            <!-- <v-col cols="12" sm="6">
                                <ReferenciaDestino ref="ReferenciaDestino"
                                    :tiposReferencia="meta.tiposReferencia"
                                    :form="form"
                                />
                            </v-col> -->
                            <!-- Episodio Clinico -->
                            <!-- <v-col cols="12" sm="6">
                                <EpisodioClinico ref="EpisodioClinico"
                                    :form="form"
                                />
                            </v-col> -->
                            <!-- Diagnosticos Egreso -->
                            <v-col cols="12">
                                <Diagnosticos ref="DiagnosticosEgreso"
                                    :items.sync="form.DiagnosticosEgreso"
                                    :form="form"
                                    formKey="DiagnosticosEgreso"

                                    :IdClasificacionDx="CLASIF_EGRESO"
                                    title="Diagnosticos de Egreso"
                                />
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="tab-complicaciones" eager>
                        <Diagnosticos ref="DiagnosticosComplicaciones"
                            :items.sync="form.DiagnosticosComplicaciones"
                            :form="form"
                            formKey="DiagnosticosComplicaciones"

                            :IdClasificacionDx="CLASIF_COMPLICACIONES"
                            title="Diagnosticos Complicaciones"
                        />
                    </v-tab-item>
                    <v-tab-item value="tab-nacimientos" eager>
                        <Diagnosticos ref="DiagnosticosNacimientos"
                            :items.sync="form.DiagnosticosNacimientos"
                            :form="form"
                            formKey="DiagnosticosNacimientos"

                            :IdClasificacionDx="CLASIF_NACIMIENTOS"
                            title="Diagnosticos de Muerte Fetal"
                        />
                    </v-tab-item>
                    <v-tab-item value="tab-mortalidad" eager>

                        <v-checkbox dense
                            label="Se realizó necropsia"
                            v-model="form.TieneNecropsia"
                            hide-details="auto"
                            :error="form.errors.has('TieneNecropsia')"
                            :error-messages="form.errors.get('TieneNecropsia')"
                        ></v-checkbox>

                        <Diagnosticos ref="DiagnosticosMortalidad"
                            :items.sync="form.DiagnosticosMortalidad"
                            :form="form"
                            formKey="DiagnosticosMortalidad"

                            :IdClasificacionDx="CLASIF_MORTALIDAD"
                            title="Diagnosticos de Mortalidad"
                        />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <v-card-actions>
                <v-btn  v-if="tieneAlta">
                    <v-icon left>mdi-printer</v-icon>
                    Papeleta Alta
                </v-btn>
                <v-btn v-if="tieneAlta">
                    <v-icon left>mdi-printer</v-icon>
                    Epicrisis
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn color="success" v-if="!tieneAlta" @click="onSave()"
                    :loading="saving"
                >
                    <v-icon left>mdi-check</v-icon>
                    Aceptar
                </v-btn>
                <v-btn color="error" v-if="tieneAlta" @click="onDelete()"
                    :loading="deleting"
                >
                    <v-icon left>mdi-close</v-icon>
                    Revertir
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import EpisodioClinico from './EpisodioClinico.vue'
import ReferenciaDestino from './ReferenciaDestino.vue'
import Diagnosticos from './AltaDiagnosticos.vue'
import { mapState } from 'vuex'

export default {
    components: {
        EpisodioClinico,
        ReferenciaDestino,
        Diagnosticos,
    },
    data() {
        return {
            tab: 'tab-egreso',
            icon: 'mdi-account-arrow-right-outline',
            // title: 'ALTA MEDICA',
            title: 'EGRESO',
            dialog: false,
            loading: false,
            saving: false,
            deleting: false,

            form: new Form({
                IdAtencion: null,
                IdPaciente: null,

                IdDestinoAtencion: null,
                IdServicioEgreso: null,
                FechaHoraEgreso: null,
                IdMedicoEgreso: null,

                IdTipoAlta: null,
                IdCamaEgreso: null,
                NroActaDef: null, // datos adicionales alta
                IdCondicionAlta: null,
                FechaEgresoAdm: null,

                // datos adicionales alta
                Pronostico: null,
                RecomendacionesyTratamiento: null,
                EnfermedadActual: null,

                IdTipoReferenciaDestino: null,
                IdEstablecimientoDestino: null,
                NroReferenciaDestino: null,
                CodigoEstablecimientoDestino: null, // info
                EstablecimientoDestino: null,   // info

                // Clase: UcEpisodioClinico
                cmdEpisodiosHistoricos: null,
                IdEpisodio: null,
                EpisodioNuevo: true,
                EpisodioCerrar: true,

                DiagnosticosEgreso: [],
                DiagnosticosComplicaciones: [],
                DiagnosticosNacimientos: [],
                DiagnosticosMortalidad: [],
                SeRealizoNecropsia: true,

                ServicioEgreso: null,

                // falta implementar
                IdMedicoRespNacimiento: null,
                TieneNecropsia: false,
            }),

            meta: {
                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            tieneAlta: false,


            CLASIF_COMPLICACIONES: 6,
            CLASIF_NACIMIENTOS: 5,
            CLASIF_MORTALIDAD: 4,
            CLASIF_EGRESO: 3,

            atencion: {},
        }
    },

    mounted() {
    },

    computed: {
        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosPorTipo() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
        },

        medicosPorServicio() {
            return this.medicos.filter(medico => {
                return medico.Servicios.includes(this.form.IdServicioEgreso)
            })
        },

        requiereCama() {
            const servicioEgreso = this.serviciosPorTipo.find(servicio => servicio.IdServicio==this.form.IdServicioEgreso)
            return servicioEgreso? servicioEgreso.EsObservacionEmergencia: false
        }
    },

    methods: {
        changeDestinoAtencion() {
            this.form.IdTipoReferenciaDestino = null
            this.form.IdEstablecimientoDestino = null
            this.form.NroReferenciaDestino = null
            this.form.CodigoEstablecimientoDestino = null
            this.form.EstablecimientoDestino = null

            this.form.IdTipoAlta = null
            this.form.IdCondicionAlta = null

            if([24, 77, 78, 79].includes(this.form.IdDestinoAtencion)){
                this.form.IdTipoAlta = 4
            }

            if(this.form.IdDestinoAtencion==25) {
                this.form.IdCondicionAlta = 4
            }
        },

        async open(IdAtencion) {
            this.dialog = true

            if(!this.loadedMeta) this.getMeta()

            await this.getAtencion(IdAtencion)

            // this.$nextTick(() => {
            //     this.$refs.EpisodioClinico.getEpisodios(this.form.IdPaciente)
            // })

            // this.getMedicosPorServicio()
        },

        close() {
            this.form.reset()
            this.form.clear()
            this.dialog = false
            this.atencion = {}
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAltaForm'
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getAtencion(IdAtencion) {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${IdAtencion}/info`)

                this.form.fill(data.data)

                this.atencion = data.data

                if(this.form.IdCondicionAlta==null){
                    this.form.EpisodioNuevo = true
                    this.form.EpisodioCerrar = true
                    this.form.FechaHoraEgreso = this.$moment().format('YYYY-MM-DD HH:mm')
                    this.form.FechaHoraEgresoAdm = this.$moment().format('YYYY-MM-DD HH:mm')
                }else {
                    this.form.FechaHoraEgreso = this.$moment(data.data.FechaHoraEgreso).format('YYYY-MM-DD HH:mm')
                    this.form.FechaHoraEgresoAdm = this.$moment(data.data.FechaHoraEgresoAdm).format('YYYY-MM-DD HH:mm')
                }

            } catch (error) {
                this.$toast('error', 'No se pudo cargar datos de la atencion')
            } finally {
                this.loading = false
            }
        },

        async onSave() {

            if(!this.varificarIntervaloEstanciaMaxima()) return

            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.form.IdAtencion}/alta`)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        varificarIntervaloEstanciaMaxima() {
            const EstanciaMaxHospitalizacion = 30;
            const FechaIngreso = this.$moment(this.atencion.FechaHoraIngreso)
            const FechaHoraEgreso = this.$moment(this.form.FechaHoraEgreso)
            const diffDays = FechaHoraEgreso.diff(FechaIngreso, 'days')+1;

            if(diffDays > EstanciaMaxHospitalizacion) {
                const message = `El intervalo entre la fecha de ingreso y egreso es mayor que la estancia máxima (${EstanciaMaxHospitalizacion} días). Fecha de Ingreso: ${FechaHoraEgreso.format('DD/MM/YYYY')} -  Fecha de Egreso: ${FechaHoraEgreso.format('DD/MM/YYYY')}. Es correcto?`
                return window.confirm(message)
            }
            return true
        },

        async onDelete() {
            try {
                this.deleting = true
                const {data} = await this.form.delete(`/emergencia/atenciones/${this.form.IdAtencion}/alta`)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
            }
        },
    }
}
</script>

<style>

</style>
