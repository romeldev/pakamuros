<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- Atencion 1 -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdDestinoAtencion -->
                            <v-col cols="12">
                                <v-select dense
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
                                <v-text-field dense
                                    label="Servicio egreso"
                                    :value="form.ServicioEgreso"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioEgreso')"
                                    :error-messages="form.errors.get('IdServicioEgreso')"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- FechaHoraEgreso -->
                            <v-col cols="12">
                                <v-text-field dense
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
                                <v-select dense
                                    :items="medicosEgreso"
                                    label="Medico Egreso"
                                    v-model="form.IdMedicoEgreso"
                                    hide-details="auto"
                                    :error="form.errors.has('IdMedicoEgreso')"
                                    :error-messages="form.errors.get('IdMedicoEgreso')"
                                    :loading="loadingMedicos"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!-- Atencion 2 -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdTipoAlta -->
                            <v-col cols="12">
                                <v-select dense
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
                                <v-select dense
                                    label="Cama Egreso"
                                    v-model="form.IdCamaEgreso"
                                    hide-details="auto"
                                    :error="form.errors.has('IdCamaEgreso')"
                                    :error-messages="form.errors.get('IdCamaEgreso')"
                                ></v-select>
                            </v-col>
                            <!-- NroActaDef -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense
                                    label="N° Acta Def."
                                    v-model="form.NroActaDef"
                                    hide-details="auto"
                                    :error="form.errors.has('NroActaDef')"
                                    :error-messages="form.errors.get('NroActaDef')"
                                ></v-text-field>
                            </v-col>
                            <!-- IdCondicionAlta -->
                            <v-col cols="12">
                                <v-select dense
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
                                <v-text-field dense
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
                        <v-textarea dense rows="2"
                            label="Pronostico y Evolucion"
                            v-model="form.Pronostico"
                            hide-details="auto"
                            :error="form.errors.has('Pronostico')"
                            :error-messages="form.errors.get('Pronostico')"
                        ></v-textarea>
                    </v-col>
                    <!-- Recomendaciones y Tratamiento -->
                    <v-col cols="12">
                        <v-textarea dense rows="2"
                            label="Recomendaciones y Tratamiento"
                            v-model="form.RecomendacionesyTratamiento"
                            hide-details="auto"
                            :error="form.errors.has('RecomendacionesyTratamiento')"
                            :error-messages="form.errors.get('RecomendacionesyTratamiento')"
                        ></v-textarea>
                    </v-col>
                    <!-- EnfermedadActual -->
                    <v-col cols="12">
                        <v-textarea dense rows="2"
                            label="Resumen Enfermedad Actual"
                            v-model="form.EnfermedadActual"
                            hide-details="auto"
                            :error="form.errors.has('EnfermedadActual')"
                            :error-messages="form.errors.get('EnfermedadActual')"
                        ></v-textarea>
                    </v-col>

                    <!-- Referencia Destino -->
                    <v-col cols="12" sm="6">
                        <ReferenciaDestino ref="ReferenciaDestino"
                            :tiposReferencia="meta.tiposReferencia"
                            :form="form"
                        />
                    </v-col>
                    <!-- Episodio Clinico -->
                    <v-col cols="12" sm="6">
                        <EpisodioClinico ref="EpisodioClinico"
                            :episodios="episodios"
                            :loadingEpisodios="loadingEpisodios"
                            :form="form"
                        />
                    </v-col>
                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <Diagnosticos ref="DiagnosticosEgreso"
                            :ordenesDx="meta.ordenesDx"
                            :tiposDx="meta.tiposDxEgreso"
                            :items.sync="form.diagnosticosEgreso"
                            :form="form"
                            formKey="diagnosticosEgreso"
                        />
                    </v-col>
                </v-row>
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
import Diagnosticos from './Diagnosticos.vue'
export default {
    components: {
        EpisodioClinico,
        ReferenciaDestino,
        Diagnosticos,
    },
    data() {
        return {
            icon: 'mdi-account-arrow-right-outline',
            // title: 'ALTA MEDICA',
            title: 'DEMO',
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

                diagnosticosEgreso: [],
                diagnosticosComplicaciones: [],
                diagnosticosNacimientos: [],
                diagnosticosMortalidad: [],
                SeRealizoNecropsia: false,

                ServicioEgreso: null,

                // falta implementar
                IdMedicoRespNacimiento: null,
                TieneNecropsia: false,
            }),

            meta: {
                tiposDxEgreso: [],
                tiposDxMortalidad: [],
                tiposDxMuerteFetal: [],
                tiposDxComplicaciones: [],
                ordenesDx: [],

                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
            },

            episodios: [],
            loadingEpisodios: false,

            medicosEgreso: [],
            loadingMedicos: false,

            loadingMeta: false,
            loadedMeta: false,

            tieneAlta: false
        }
    },

    mounted() {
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

        async openForm(IdAtencion) {
            this.dialog = true

            if(!this.loadedMeta) this.getMeta()

            await this.getAtencion(IdAtencion)

            this.getMedicosPorServicio()

            this.getEpisodiosClinicos(this.form.IdPaciente)
        },

        closeForm() {
            this.form.reset()
            this.form.clear()
            this.dialog = false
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
                const {data} = await axios.get(`/emergencia/atenciones/${IdAtencion}/show-in-alta`)

                this.form.fill(data.data)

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

        async getEpisodiosClinicos(IdPaciente) {
            try {
                this.loadingEpisodios = true
                const {data} = await axios.get(`/emergencia/pacientes/${IdPaciente}/episodios-clinicos`)
                this.loadingEpisodios = true
                this.episodios = data.data
            } catch (error) {
                this.$toast('error', 'No se pudo obtener los episodios clinicos')
            } finally {
                this.loadingEpisodios = false
            }
        },

        async getMedicosPorServicio() {
            try {
                this.loadingMedicos = true
                this.medicosEgreso = []
                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicioEgreso
                })

                this.medicosEgreso = items.map( x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicos = false
            }
        },

        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.form.IdAtencion}/alta`)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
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
