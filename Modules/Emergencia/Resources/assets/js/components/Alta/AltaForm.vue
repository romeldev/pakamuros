<template>
    <v-card :loading="loading" outlined width="700px">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-title>

        <v-card-text>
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

            <v-tabs-items v-model="tab" class="pt-5">
                <v-tab-item value="tab-egreso" eager>
                    <v-row>
                        <!-- IdServicioEgreso -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                :items="serviciosPorTipo"
                                label="Servicio egreso"
                                v-model="form.ServicioEgreso"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioEgreso')"
                                :error-messages="form.errors.get('IdServicioEgreso')"
                                disabled
                            ></v-text-field>
                        </v-col>
                        <!-- FechaHoraEgreso -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha Alta"
                                v-model="form.FechaHoraEgreso"
                                hide-details="auto"
                                :error="form.errors.has('FechaHoraEgreso')"
                                :error-messages="form.errors.get('FechaHoraEgreso')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- IdDestinoAtencion -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.destinosAtencion"
                                item-text="text2"
                                :label="`Destino ${this.form.IdDestinoAtencion || ''}`"
                                v-model="form.IdDestinoAtencion"
                                hide-details="auto"
                                :error="form.errors.has('IdDestinoAtencion')"
                                :error-messages="form.errors.get('IdDestinoAtencion')"
                                @change="changeDestinoAtencion"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <!-- IdTipoAlta -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposAlta"
                                item-text="text2"
                                label="Tipo Alta"
                                v-model="form.IdTipoAlta"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoAlta')"
                                :error-messages="form.errors.get('IdTipoAlta')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <!-- IdMedicoEgreso -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Medico Egreso"
                                v-model="form.MedicoEgreso"
                                hide-details="auto"
                                :error="form.errors.has('IdMedicoEgreso')"
                                :error-messages="form.errors.get('IdMedicoEgreso')"
                                disabled
                            ></v-text-field>
                        </v-col>
                         <!-- IdCondicionAlta -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.condicionesAlta"
                                item-text="text2"
                                label="Condicion Alta"
                                v-model="form.IdCondicionAlta"
                                hide-details="auto"
                                :error="form.errors.has('IdCondicionAlta')"
                                :error-messages="form.errors.get('IdCondicionAlta')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <!-- NroActaDef -->
                        <v-col cols="12" sm="3">
                            <v-text-field dense outlined
                                label="N° Acta Def."
                                v-model="form.NroActaDef"
                                hide-details="auto"
                                :error="form.errors.has('NroActaDef')"
                                :error-messages="form.errors.get('NroActaDef')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- IdCamaEgreso -->
                        <v-col cols="12" sm="3">
                            <v-select dense outlined
                                label="Cama Egreso"
                                v-model="form.IdCamaEgreso"
                                hide-details="auto"
                                :error="form.errors.has('IdCamaEgreso')"
                                :error-messages="form.errors.get('IdCamaEgreso')"
                                :disabled="requiereCama"
                            ></v-select>
                        </v-col>
                        <!-- FechaHoraEgresoAdm -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha alta adm."
                                v-model="form.FechaHoraEgresoAdm"
                                hide-details="auto"
                                :error="form.errors.has('FechaHoraEgresoAdm')"
                                :error-messages="form.errors.get('FechaHoraEgresoAdm')"
                                :readonly="readonly"
                                v-if="false"
                            ></v-text-field>
                        </v-col>

                        <!-- Pronostico -->
                        <v-col cols="12">
                            <v-textarea dense rows="2" outlined
                                label="Pronostico y Evolucion"
                                v-model="form.Pronostico"
                                hide-details="auto"
                                :error="form.errors.has('Pronostico')"
                                :error-messages="form.errors.get('Pronostico')"
                                :readonly="readonly"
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
                                :readonly="readonly"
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
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <!-- ProcQuirurgicos -->
                        <v-col cols="12">
                            <v-textarea dense rows="2" outlined
                                label="Procedimientos Medicos - Quirurgicos"
                                v-model="form.ProcQuirurgicos"
                                hide-details="auto"
                                :error="form.errors.has('ProcQuirurgicos')"
                                :error-messages="form.errors.get('ProcQuirurgicos')"
                                :readonly="readonly"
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
                                :readonly="readonly"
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
                        :readonly="readonly"
                    />
                </v-tab-item>
            </v-tabs-items>
        </v-card-text>

        <v-card-actions>
            <v-btn  v-if="tieneAlta" outlined color="emergencia" @click="generateHistoria()">
                <v-icon left>mdi-file-account-outline</v-icon>
                HISTORIA
            </v-btn>
            <v-btn  v-if="tieneAlta" outlined color="success" @click="generatePapeleta()">
                <v-icon left>mdi-file-document-arrow-right-outline</v-icon>
                PAPELETA
            </v-btn>
            <v-btn  v-if="tieneAlta" outlined color="orange" @click="generateEpicrisis()">
                <v-icon left>mdi-file-replace-outline</v-icon>
                EPICRISIS
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn color="success" v-if="!tieneAlta" @click="onSave()"
                :loading="saving"
            >
                <v-icon left>mdi-check</v-icon>
                Aceptar
            </v-btn>
            <v-btn color="error" text v-if="tieneAlta" @click="$refs.RevertirAlta.open()"
                :loading="deleting"
            >
                Revertir
            </v-btn>
        </v-card-actions>

        <RevertirAlta ref="RevertirAlta" :IdAtencion="atencion.IdAtencion" @submited="handleRevertirAlta" />
    </v-card>
</template>

<script>
import EpisodioClinico from './EpisodioClinico.vue'
import ReferenciaDestino from './ReferenciaDestino.vue'
import Diagnosticos from './AltaDiagnosticos.vue'
import RevertirAlta from './RevertirAlta.vue'
import { mapState } from 'vuex'

export default {
    props: {
        atencion: { type: Object },
        evolucionActual: { type: Object },
        estanciaActual: { type: Object },
        diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        EpisodioClinico,
        ReferenciaDestino,
        Diagnosticos,
        RevertirAlta,
    },
    data() {
        return {
            tab: 'tab-file-account-outline',
            // title: 'ALTA MEDICA',
            // icon: 'mdi-door-open',
            icon: 'mdi-file',
            title: 'HISTORIA - EMERGENCIA',
            loading: false,
            saving: false,
            deleting: false,

            form: new Form({
                IdAtencion: null,

                IdDestinoAtencion: null,
                IdServicioEgreso: null,
                FechaHoraEgreso: null,
                IdMedicoEgreso: null,

                IdTipoAlta: null,
                IdCamaEgreso: null,
                NroActaDef: null, // datos adicionales alta
                IdCondicionAlta: null,
                FechaHoraEgresoAdm: null,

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
                MedicoEgreso: null,

                // falta implementar
                IdMedicoRespNacimiento: null,
                TieneNecropsia: false,

                // (new)
                ProcQuirurgicos: null,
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

        }
    },

    mounted() {
        this.getMeta()


        this.setDataForm()
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosPorTipo() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
        },

        requiereCama() {
            const servicioEgreso = this.serviciosPorTipo.find(servicio => servicio.IdServicio==this.form.IdServicioEgreso)
            return servicioEgreso? servicioEgreso.EsObservacionEmergencia: false
        },

        readonly() {
            return this.tieneAlta
        },
    },

    methods: {

        setDataForm() {
            this.tieneAlta = !!this.atencion.FechaHoraEgreso

            if(this.tieneAlta){
                this.form.IdAtencion = this.atencion.IdAtencion
                this.form.IdDestinoAtencion = this.atencion.IdDestinoAtencion
                this.form.IdTipoAlta = this.atencion.IdTipoAlta
                this.form.IdMedicoEgreso = this.atencion.IdMedicoEgreso
                this.form.IdCondicionAlta = this.atencion.IdCondicionAlta
                this.form.FechaHoraEgreso =  this.$moment(this.atencion.FechaHoraEgreso).format('YYYY-MM-DDTHH:mm')
                this.form.FechaHoraEgresoAdm = this.atencion.FechaHoraEgresoAdm
                this.form.IdCamaEgreso = this.atencion.IdCamaEgreso
                this.form.IdServicioEgreso = this.atencion.IdServicioEgreso
                this.form.MedicoEgreso = this.atencion.MedicoEgreso
                this.form.Pronostico = this.atencion.Pronostico
                this.form.RecomendacionesyTratamiento = this.atencion.RecomendacionesyTratamiento
                this.form.EnfermedadActual = this.atencion.EnfermedadActual
                this.form.NroActaDef = this.atencion.NroActaDef
                this.form.ProcQuirurgicos = this.atencion.ProcQuirurgicos
                this.form.ServicioEgreso = this.atencion.ServicioEgreso
                this.form.DiagnosticosEgreso = this.diagnosticos.filter(x => x.IdClasificacionDx==this.CLASIF_EGRESO)
                // console.log('atencion diagnosticos', this.form.data())
            }else {
                this.setDataFormDefault()
            }
        },

        setDataFormDefault() {
            this.form.IdAtencion = this.atencion.IdAtencion
            this.form.IdServicioEgreso = this.estanciaActual.IdServicio
            this.form.ServicioEgreso = this.estanciaActual.Servicio

            if(this.$user() && this.$user().IdMedico) {
                this.form.IdMedicoEgreso = this.$user().IdMedico
                this.form.MedicoEgreso = this.$user().ApellidosNombres
            }
            this.form.FechaHoraEgreso = this.$moment().format('YYYY-MM-DDTHH:mm')

            // console.log('dx ultima evolucion', this.evolucionActual.Diagnosticos)

            this.form.DiagnosticosEgreso = this.evolucionActual.Diagnosticos.map(item => {
                return {
                    IdDiagnostico: item.IdDiagnostico,
                    Codigo: item.Codigo,
                    Diagnostico: item.Diagnostico,
                    IdSubClasificacionDx: null,
                    IdOrdenDx: item.IdOrdenDx,
                }
            })

            // this.form.DiagnosticosEgreso = this.diagnosticos.filter(x => x.IdClasificacionDx==this.CLASIF_EGRESO)

        },

        changeDestinoAtencion() {
            this.form.IdTipoReferenciaDestino = null
            this.form.IdEstablecimientoDestino = null
            this.form.NroReferenciaDestino = null
            this.form.CodigoEstablecimientoDestino = null
            this.form.EstablecimientoDestino = null

            this.form.IdTipoAlta = null
            this.form.IdCondicionAlta = null

            // Domicilio-Alta, otros, citado
            if([20, 26, 65].includes(this.form.IdDestinoAtencion)){
                this.form.IdTipoAlta = 1 // Alta por indicacion medica
                this.form.IdCondicionAlta = 2 // Mejorado
            }

            // Referncias/Contrareferencia
            if([24, 77, 78, 79].includes(this.form.IdDestinoAtencion)){
                this.form.IdTipoAlta = 4 // Referencia
                this.form.IdCondicionAlta = 2 // Mejorado
            }

            // Morgue
            if(this.form.IdDestinoAtencion==25) {
                this.form.IdTipoAlta = 1 // Alta por indicacion medica
                this.form.IdCondicionAlta = 4 // Fallecido
            }

            // hospitalizacion
            if(this.form.IdDestinoAtencion==21) {
                this.form.IdTipoAlta = 6
                this.form.IdCondicionAlta = 2 // Mejorado
            }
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

        async onSave() {
            // if(!this.varificarIntervaloEstanciaMaxima()) return
            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.form.IdAtencion}/alta`)
                const res = data.data
                this.$toast('success', res.message)
                this.tieneAlta = true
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

        handleRevertirAlta(data) {
            this.tieneAlta = false
            this.form.clear()
            this.form.reset()
            this.setDataFormDefault()
        },

        generateHistoria(item) {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/historia`
            window.open(url,'_blank');
        },

        generatePapeleta(item) {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/papeleta`
            window.open(url,'_blank');
        },

        generateEpicrisis(item) {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/epicrisis`
            window.open(url,'_blank');
        },
    }
}
</script>

<style>

</style>
