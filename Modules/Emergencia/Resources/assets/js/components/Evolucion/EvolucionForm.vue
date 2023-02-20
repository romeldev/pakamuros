<template>
    <v-card :loading="loading" flat>
        <v-tabs
            v-model="tab"
            background-color="info"
            dark
            show-arrows
        >
            <v-tab
                v-for="(item, index) in tabs"
                :href="`#${item.href}`"
                :key="index"
            >
                <v-icon left>{{ item.icon }}</v-icon>
                {{ item.text }}
            </v-tab>
        </v-tabs>

        <v-card-text class="px-0 py-3">
            <v-tabs-items v-model="tab">


                <!-- Formulario -->
                <v-tab-item value="tab-datos">
                    <v-card outlined>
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
                                    :disabled="action!='create'"
                                ></v-text-field>
                            </v-col>
                            <!-- IdMedico -->
                            <v-col cols="12" sm="6">
                                <v-autocomplete dense
                                    :items="medicosDelServicio"
                                    :label="`Medico ${this.form.IdMedico || ''}`"
                                    v-model="form.IdMedico"
                                    hide-details="auto"
                                    :error="form.errors.has('IdMedico')"
                                    :error-messages="form.errors.get('IdMedico')"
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
                                <ExamenFisico :form="form" />
                                <ErrorMessage class="pt-3"
                                    v-if="form.errors.has('ExamenFisico')"
                                    :message="form.errors.get('ExamenFisico')"
                                />
                            </v-col>
                        </v-row>
                        <v-divider></v-divider>

                        <v-row class="mx-2">
                            <!-- Apreciacion -->
                            <v-col cols="12" sm="6">
                                <v-textarea dense rows="2"
                                    label="Apreciacion"
                                    v-model="form.Apreciacion"
                                    hide-details="auto"
                                    :error="form.errors.has('Apreciacion')"
                                    :error-messages="form.errors.get('Apreciacion')"
                                ></v-textarea>
                            </v-col>
                            <!-- Plan -->
                            <v-col cols="12" sm="6">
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
                                <v-textarea dense rows="3" outlined
                                    label="Evolucion"
                                    v-model="form.Evolucion"
                                    hide-details="auto"
                                    :error="form.errors.has('Evolucion')"
                                    :error-messages="form.errors.get('Evolucion')"
                                    background-color="amber lighten-4"
                                    color="orange orange-darken-4"
                                ></v-textarea>
                            </v-col>

                            <error-message :message="form.errors.get('IdAtencion')" />
                            <error-message :message="form.errors.get('IdServicio')" />
                        </v-row>

                        <v-card-actions class="mx-3">
                            <!-- <v-btn color="orange" dark
                                @click="onCloseEvolucion()"
                                v-if="!form.IdEvolucion"
                                :loading="saving"
                            >
                                <v-icon>mdi-close</v-icon>
                                Cerrar
                            </v-btn> -->

                            <v-btn color="grey dark-1" dark
                                @click="closeForm()"
                                v-if="['create', 'edit', 'show'].includes(action)"
                            >Limpiar</v-btn>

                            <v-btn color="info"
                                v-if="form.IdEvolucion"
                                @click="printEvolucion()"
                            >Historia</v-btn>

                            <v-spacer></v-spacer>

                            <v-btn color="error"
                                @click="onDelete()"
                                v-if="action=='edit'"
                                :loading="deleting"
                            >Eliminar</v-btn>
                            <v-btn color="success"
                                @click="onSubmit()"
                                v-if="action=='edit'"
                                :loading="saving"
                            >Actualizar</v-btn>
                            <v-btn color="primary"
                                @click="onSubmit()"
                                v-if="action=='create'"
                                :loading="saving"
                            >Crear</v-btn>
                        </v-card-actions>
                    </v-card>
                </v-tab-item>

                <v-tab-item value="tab-diagnosticos" eager>
                    <EvolucionDiagnosticos ref="EvolucionDiagnosticos"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-prescripciones" eager>
                    <EvolucionPrescripciones ref="EvolucionPrescripciones"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-dietas" eager>
                    <EvolucionDietas ref="EvolucionDietas"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-medicamentos" eager>
                    <EvolucionMedicamentos ref="EvolucionMedicamentos"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-procedimientos" eager>
                    <EvolucionProcedimientos ref="EvolucionProcedimientos"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-interconsultas" eager>
                    <Interconsultas ref="Interconsultas"
                        :IdTipoServicio="2"
                        :IdEvolucion="form.IdEvolucion"
                        :IdAtencion="atencion.IdAtencion"
                        :IdServicio="estanciaActual.IdServicio"
                        :IdPaciente="atencion.IdPaciente"
                        :readMode="inReadMode"
                    />

                </v-tab-item>
            </v-tabs-items>
        </v-card-text>
    </v-card>
</template>

<script>
import EvolucionDiagnosticos from '../EvolucionDiagnostico/Index.vue'
import EvolucionMedicamentos from './EvolucionMedicamentos.vue'
import EvolucionProcedimientos from './EvolucionProcedimientos.vue'
import EvolucionPrescripciones from './EvolucionPrescripciones.vue'
import EvolucionDietas from '../EvolucionDieta/Index.vue'
import Interconsultas from '../Interconsulta/Index.vue'
import ExamenFisico from './ExamenFisico.vue'

import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        EvolucionDiagnosticos,
        EvolucionMedicamentos,
        EvolucionProcedimientos,
        EvolucionPrescripciones,
        EvolucionDietas,
        Interconsultas,
        ExamenFisico,
    },

    props: {
        loading: { type: Boolean }
    },

    data() {
        return {
            tab: 'tab-datos',
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCION',
            saving: false,
            deleting: false,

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

            action: null,
            index: null,

            tabs: [
                { text: 'Info', href: 'tab-datos', icon: 'mdi-information' },
                { text: 'Diagnosticos', href: 'tab-diagnosticos', icon: 'mdi-file' },
                { text: 'Prescripcion', href: 'tab-prescripciones', icon: 'mdi-prescription' },
                { text: 'Dietas', href: 'tab-dietas', icon: 'mdi-food' },
                { text: 'Medicamentos', href: 'tab-medicamentos', icon: 'mdi-pill' },
                { text: 'Apoyo Diagnostico', href: 'tab-procedimientos', icon: 'mdi-file-move-outline' },
                { text: 'Interconsultas', href: 'tab-interconsultas', icon: 'mdi-handshake' },
            ]
        }
    },

    mounted() {
        //TODO: cargar la ultima evolucion si esque tiene sino completar con los datos de la atencion de emergencia
        // this.loadFirstEvolucion()
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            medicos: state => state.repo.maestras.medicos,
            evoluciones: state => state.emergencia.evolucion.evoluciones,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/evolucion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual() {
            return this.evolucionActual && this.evolucionActual.IdEvolucion === this.form.IdEvolucion
        },

        inReadMode() {
            return !this.esEvolucionActual
        },

        medicosDelServicio() {
            return this.medicos.filter(m => m.Servicios.includes(this.estanciaActual.IdServicio))
        },

        esPrimeraEvolucion() {
            return this.evoluciones.length == 0
        },
    },

    methods: {
        printEvolucion() {
            window.open(`/emergerencia/evoluciones/${this.form.IdEvolucion}/historia`, '_blank')
        },

        async getConsultaAsEvolucion() {
            const consulta = await this.$store.dispatch('emergencia/atencion/getConsultaEmergencia')

            const item = {
                IdEvolucion: null,
                IdAtencion: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Fecha: this.$moment(),

                // Subjetivo: [
                //     consulta.Motivo,
                //     consulta.TE,
                //     consulta.Relato,
                //     consulta.Antecedentes,
                // ].join('\n'),

                Subjetivo: consulta.Relato,

                EFGeneral: consulta.EFGeneral,
                EFRespiratorio: consulta.EFRespiratorio,
                EFCardiovascular: consulta.EFCardiovascular,
                EFAbdomen: consulta.EFAbdomen,
                EFNeurologico: consulta.EFNeurologico,
                EFGenitourinario: consulta.EFGentouriano,
                EFLocomotor: consulta.EFLocomotor,
                Otros: consulta.Otros,

                Apreciacion: null,
                Plan: null,
                Evolucion: null,
            }

            return item
        },

        async openForm({action='create', item=null, index=null}){
            // console.log('openForm', {action, item, index})
            // return

            this.form.clear()
            this.form.reset()
            this.action = action
            this.index = index
            // this.tab = 'tab-datos'
            const itemTmp = JSON.parse(JSON.stringify(item))

            if(action!='create'){
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }else{
                if(this.esPrimeraEvolucion){
                    item = await this.getConsultaAsEvolucion()
                    this.form.fill(item)
                }

                this.form.IdAtencion = this.atencion.IdAtencion
                this.form.SecuenciaEstancia = this.estanciaActual.Secuencia
                this.form.IdServicio = this.estanciaActual.IdServicio
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
                this.autoSelectMedico()
            }
        },

        async onSubmit() {
            // console.log('onSubmit', this.form.data())
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/evoluciones`: `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const {data} = await this.form.submit(method, url)
                // return;
                if( this.action=='create'){
                    this.$toast('success', 'Evolucion registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.action = 'edit'
                    data.data.Fecha = this.$moment(data.data.Fecha).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(data.data)
                    //TODO: cambiar a un solo formulario
                    console.log('form create->edit', this.form.data())
                    // this.$refs.EvolucionPrescripcion.getData()
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Evolucion actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.form.fill(data.data)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                this.form.clear()
                const method = 'DELETE'
                const url = `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const {data} = await this.form.submit(method, url)

                if(data.data.status) {
                    this.$emit('submited', { action: 'delete', item: this.form.data(), index: this.index })
                    this.$toast('info', data.data.message)
                    this.closeForm()
                }else {
                    this.$toast('error', data.data.message)
                }
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se puede eliminar la evolucion')
            } finally {
                this.deleting = false
            }
        },

        autoSelectMedico() {
            const IdMedico = this.$store.getters['GET_USER'].IdMedico
            const foundMedico = this.medicosDelServicio.find(x => x.IdMedico==IdMedico)
            if(foundMedico) this.form.IdMedico = IdMedico
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            // this.$refs.EvolucionPrescripcion.clearForm()
        },
    }
}
</script>

<style>

</style>
