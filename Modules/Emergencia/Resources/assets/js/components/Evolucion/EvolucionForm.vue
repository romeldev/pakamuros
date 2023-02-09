<template>
    <v-dialog v-model="dialog" width="80%" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} {{ form.IdEvolucion }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="p-0">
                <v-card outlined tile>
                    <v-tabs
                        v-model="tab"
                        background-color="info"
                        dark
                        show-arrows
                    >
                        <v-tab href="#tab-datos">
                            Datos
                        </v-tab>
                        <v-tab href="#tab-diagnosticos" :disabled="action=='create'">
                            <v-icon left>mdi-file</v-icon>
                            Diagnosticos
                        </v-tab>
                        <v-tab href="#tab-prescripcion" :disabled="action=='create'">
                            <v-icon left>mdi-prescription</v-icon>
                            Prescripcion
                        </v-tab>
                        <v-tab href="#tab-dietas" :disabled="action=='create'">
                            <v-icon left>mdi-food</v-icon>
                            Dietas
                        </v-tab>
                        <v-tab href="#tab-medicamentos" :disabled="action=='create'">
                            <v-icon left>mdi-pill</v-icon>
                            Medicamentos
                        </v-tab>
                        <v-tab href="#tab-procedimientos" :disabled="action=='create'">
                            <v-icon left>mdi-file-move-outline</v-icon>
                            Apoyo Diagnostico
                        </v-tab>
                        <!-- <v-tab href="#tab-indicaciones" :disabled="action=='create'">
                            Indicaciones Medicas
                        </v-tab> -->
                    </v-tabs>

                    <v-tabs-items v-model="tab">
                        <v-tab-item value="tab-datos">
                            <v-row class="m-2">
                                <!-- Fecha -->
                                <v-col cols="12" sm="6">
                                    <v-text-field dense
                                        type="datetime-local"
                                        label="Fecha"
                                        v-model="form.Fecha"
                                        hide-details="auto"
                                        :error="form.errors.has('Fecha')"
                                        :error-messages="form.errors.get('Fecha')"
                                        disabled
                                    ></v-text-field>
                                </v-col>
                                <!-- IdMedico -->
                                <v-col cols="12" sm="6">
                                    <v-autocomplete dense
                                        :items="medicos"
                                        :label="`Medico ${this.form.IdMedico || ''}`"
                                        v-model="form.IdMedico"
                                        hide-details="auto"
                                        :error="form.errors.has('IdMedico')"
                                        :error-messages="form.errors.get('IdMedico')"
                                        :loading="loadingMedicos"
                                        :disabled="action!='create'"
                                    ></v-autocomplete>
                                </v-col>
                                <!-- Subjetivo -->
                                <v-col cols="12">
                                    <v-textarea dense rows="2"
                                        label="Subjetivo"
                                        v-model="form.Subjetivo"
                                        hide-details="auto"
                                        :error="form.errors.has('Subjetivo')"
                                        :error-messages="form.errors.get('Subjetivo')"
                                    ></v-textarea>
                                </v-col>
                            </v-row>

                            <!-- EXAMEN FISICO -->
                            <v-divider class="mb-0"></v-divider>
                            <v-card-subtitle>EXAMEN FISICO</v-card-subtitle>
                            <v-row class="mx-2">
                                <v-col cols="12">
                                    <Objetivo :form="form" />
                                </v-col>
                            </v-row>
                            <v-divider></v-divider>

                            <v-row class="mx-2">
                                <!-- Apreciacion -->
                                <v-col cols="12">
                                    <v-textarea dense rows="2"
                                        label="Apreciacion"
                                        v-model="form.Apreciacion"
                                        hide-details="auto"
                                        :error="form.errors.has('Apreciacion')"
                                        :error-messages="form.errors.get('Apreciacion')"
                                    ></v-textarea>
                                </v-col>
                                <!-- Plan -->
                                <v-col cols="12">
                                    <v-textarea dense rows="2"
                                        label="Plan"
                                        v-model="form.Plan"
                                        hide-details="auto"
                                        :error="form.errors.has('Plan')"
                                        :error-messages="form.errors.get('Plan')"
                                    ></v-textarea>
                                </v-col>
                                <!-- Evolucion -->
                                <v-col cols="12">
                                    <v-textarea dense rows="4" outlined
                                        label="Evolucion"
                                        v-model="form.Evolucion"
                                        hide-details="auto"
                                        :error="form.errors.has('Evolucion')"
                                        :error-messages="form.errors.get('Evolucion')"
                                        background-color="amber lighten-4"
                                        color="orange orange-darken-4"
                                    ></v-textarea>
                                </v-col>

                                <!-- Header errors -->
                                <!-- <v-col cols="12"> -->
                                    <error-message :message="form.errors.get('IdAtencion')" />
                                    <error-message :message="form.errors.get('IdServicio')" />
                                <!-- </v-col> -->

                            </v-row>
                        </v-tab-item>

                        <v-tab-item value="tab-diagnosticos" eager>
                            <EvolucionDiagnosticos ref="EvolucionDiagnosticos" class="m-3"
                                :IdAtencion="IdAtencion"
                                :IdClasificacion="7"
                                :diagnosticos.sync="diagnosticos"
                                :readMode="action=='show'"
                            />
                        </v-tab-item>

                        <v-tab-item value="tab-prescripcion" eager class="p-3">
                            <EvolucionPrescripcion ref="EvolucionPrescripcion"
                                :IdEvolucion="form.IdEvolucion"
                                :IdAtencion="form.IdAtencion"
                                :readMode="action=='show'"
                            />
                        </v-tab-item>

                        <v-tab-item value="tab-dietas" eager class="p-3">
                            <EvolucionDietas ref="EvolucionDietas"
                                :IdEvolucion="form.IdEvolucion"
                                :IdAtencion="form.IdAtencion"
                                :readMode="action=='show'"
                            />
                        </v-tab-item>

                        <v-tab-item value="tab-medicamentos" eager class="p-3">
                            <EvolucionMedicamentos ref="EvolucionMedicamentos"
                                :IdEvolucion="form.IdEvolucion"
                                :readMode="action=='show'"
                            />
                        </v-tab-item>

                        <v-tab-item value="tab-procedimientos" eager class="p-3">
                            <EvolucionProcedimientos ref="EvolucionProcedimientos"
                                :IdEvolucion="form.IdEvolucion"
                                :readMode="action=='show'"
                            />
                        </v-tab-item>

                        <!-- <v-tab-item value="tab-medicamentos" eager class="p-3">
                            <RecetasPrevias ref="RecetasPrevias"
                                @click:copy="handleCopyReceta"
                                :diagnosticos="diagnosticos"

                                :IdAtencion="IdAtencion"
                                :IdCuenta="IdCuenta"
                                :IdTipoFinanciamiento="IdTipoFinanciamiento"

                                :IdMedico="form.IdMedico"
                                :IdServicio="form.IdServicio"
                                :IdEvolucion="form.IdEvolucion"
                            />
                        </v-tab-item> -->

                        <!-- <v-tab-item value="tab-indicaciones" eager>
                            <Indicaciones ref="Indicaciones" class="m-2"
                                :recetas="recetas"
                                :dietas="meta.dietas"
                            />
                        </v-tab-item> -->
                    </v-tabs-items>
                </v-card>
            </v-card-text>
            <v-card-actions v-show="tab=='tab-datos'">
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Objetivo from './Objetivo.vue'
import EvolucionDiagnosticos from '../EvolucionDiagnostico/Index.vue'
import RecetasPrevias from './RecetasPrevias.vue'
import Indicaciones from './Indicaciones.vue'
import EvolucionMedicamentos from './EvolucionMedicamentos.vue'
import EvolucionProcedimientos from './EvolucionProcedimientos.vue'
import EvolucionPrescripcion from './EvolucionPrescripcion.vue'
import EvolucionDietas from './../EvolucionDieta/Index.vue'

export default {
    components: {
        Objetivo,
        EvolucionDiagnosticos,
        RecetasPrevias,
        Indicaciones,
        EvolucionMedicamentos,
        EvolucionProcedimientos,
        EvolucionPrescripcion,
        EvolucionDietas,
    },
    props: {
        IdAtencion: { type: Number },
        IdEstanciaActual: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCION',
            dialog: false,
            saving: false,
            loading: false,

            tab: 'tab-datos',

            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Fecha: null,

                Subjetivo: null,
                // Objetivo
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitourinario: null,
                EFLocomotor: null,
                Otros: null,

                Apreciacion: null,
                Plan: null,
                Evolucion: null,
            }),

            diagnosticos: [],

            medicos: [],
            loadingMedicos: false,

            meta: {
                dietas: []
            },
            loadedMeta: false,
            loadingMeta: false,

            index: null,
            action: null,
        }
    },

    computed: {
        sameEstancia() {
            return this.IdEstanciaActual == this.form.IdEstancia
        },
    },


    methods: {
        handleCopyReceta(receta) {
            this.$refs.Recetas.openForm({ action: 'create', item: receta, index: null })
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.tab = 'tab-datos'
            const itemTmp = JSON.parse(JSON.stringify(item))

            // if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
                this.loadDiagnosticos()
                this.loadPrescripcion()
                this.loadDietas()
                // this.loadRecetas()
            }else{
                this.form.IdAtencion = itemTmp.IdAtencion
                this.form.SecuenciaEstancia = itemTmp.SecuenciaEstancia
                this.form.IdServicio = itemTmp.IdServicio
                this.form.IdMedico = itemTmp.IdMedico
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }
            // this.getMedicosPorServicio()
        },

        loadDiagnosticos() {
            this.$nextTick(() => {
                this.$refs.EvolucionDiagnosticos.getData(this.form.IdEvolucion)
            })
        },

        loadPrescripcion() {
            this.$nextTick(() => {
                this.$refs.EvolucionPrescripcion.getHistorialEvoluciones()
            })
        },
        loadDietas() {
            this.$nextTick(() => {
                this.$refs.EvolucionDietas.getData()
            })
        },

        loadRecetas() {
            this.$nextTick(() => {
                const recetaConfig = {
                    IdServicio: this.form.IdServicio,
                    IdMedico: this.form.IdMedico,
                    IdEvolucion: this.form.IdEvolucion,
                }
                // console.log('loadReceta recetaConfig', recetaConfig)
                this.$refs.Recetas.getData(recetaConfig)
                this.$refs.RecetasPrevias.getData(this.form.IdEvolucion)
            })
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false,
            this.$refs.EvolucionPrescripcion.clearForm()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaVisitaMedicaForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/evoluciones`: `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const {data} = await this.form.submit(method, url)
                // return;
                if( this.action== 'create'){
                    this.$toast('success', 'Visita registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.action = 'edit'
                    data.data.Fecha = this.$moment(data.data.Fecha).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(data.data)
                    this.loadDiagnosticos()
                    // this.$refs.EvolucionPrescripcion.getData()
                    // this.loadRecetas()
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Visita actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.form.fill(data.data)
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Visita eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                    this.closeForm()
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMedicosPorServicio() {
            try {
                this.loadingMedicos = true
                this.medicos = []
                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicio
                })

                this.medicos = items.map( x => {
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
    }
}
</script>

<style>

</style>
