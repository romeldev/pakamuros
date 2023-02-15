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
                <v-tab-item value="tab-datos">
                    <EvolucionForm ref="EvolucionForm"
                        :form="form"
                        :readMode="inReadMode"

                        :atencion="atencion"
                        :estanciaActual="estanciaActual"
                        :medicosDelServicio="medicosDelServicio"
                    />
                </v-tab-item>

                <!-- ok -->
                <v-tab-item value="tab-diagnosticos" eager>
                    <EvolucionDiagnosticos ref="EvolucionDiagnosticos"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <v-tab-item value="tab-prescripciones" eager>
                    <EvolucionPrescripcions ref="EvolucionPrescripcions"
                        :IdEvolucion="form.IdEvolucion"
                        :readMode="inReadMode"
                    />
                </v-tab-item>

                <!-- ok -->
                <v-tab-item value="tab-dietas" eager>
                    <EvolucionDietas ref="EvolucionDietas"
                        :IdEvolucion="form.IdEvolucion"
                        ::readMode="inReadMode"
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
                    />

                </v-tab-item>
            </v-tabs-items>
        </v-card-text>
        <!-- <v-card-actions v-show="tab=='tab-datos'"> -->

    </v-card>
</template>

<script>

import EvolucionForm from './EvolucionForm.vue'
import EvolucionDiagnosticos from '../EvolucionDiagnostico/Index.vue'
import EvolucionMedicamentos from './EvolucionMedicamentos.vue'
import EvolucionProcedimientos from './EvolucionProcedimientos.vue'
import EvolucionPrescripcions from './EvolucionPrescripcions.vue'
import EvolucionDietas from '../EvolucionDieta/Index.vue'
import Interconsultas from '../Interconsulta/Index.vue'

import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        EvolucionForm,
        EvolucionDiagnosticos,
        EvolucionMedicamentos,
        EvolucionProcedimientos,
        EvolucionPrescripcions,
        EvolucionDietas,
        Interconsultas,
    },

    data() {
        return {
            author: 'romel',
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCION',
            saving: false,
            loading: false,

            tab: 'tab-interconsultas',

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

    async mounted() {
        await this.$store.dispatch('emergencia/evolucion/loadData', this.atencion.IdAtencion)

        //TODO: cargar la ultima evolucion si esque tiene sino completar con los datos de la atencion de emergencia
        // this.loadFirstEvolucion()
    },

    computed: {
        inReadMode() {
            return false
            // return this.action == 'show'
        },

        IdEvolucion() {
            return this.form.IdEvolucion
        },

        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            medicos: state => state.repo.maestras.medicos,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/evolucion/GET_EVOLUCION_ACTUAL',
        }),

        medicosDelServicio() {
            return this.medicos.filter(m => m.Servicios.includes(this.estanciaActual.IdServicio))
        },
    },

    methods: {
        async loadFirstEvolucion() {
            // console.log('evolucionAcutal', this.evolucionActual)
            if (!this.evolucionActual) {
                this.openForm({ action: 'edit', item: this.evolucionActual })
            } else {

                const consulta = await this.$store.dispatch('emergencia/atencion/getConsultaEmergencia')

                

                const item = {
                    IdEvolucion: null,
                    IdAtencion: null,
                    IdServicio: null,
                    SecuenciaEstancia: null,
                    IdMedico: null,
                    Fecha: this.$moment(),

                    Subjetivo: [
                        consulta.Motivo,
                        consulta.TE,
                        consulta.Relato,
                        consulta.Antecedentes,
                    ].join('\n'),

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

                console.log('consulta emer', consulta)

                this.openForm({ action: 'copy', item})
            }
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.action = action
            this.index = index
            // this.tab = 'tab-datos'

            const itemTmp = JSON.parse(JSON.stringify(item))

            if(this.action=='copy'){
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
                this.action = 'create'
                this.autoSelectMedico()
            }else {

                    if(action!='create'){
                        itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                        this.form.fill(itemTmp)
                        // this.loadPrescripcion()
                        // this.loadDietas()
                    }else{
                        this.form.IdAtencion = this.atencion.IdAtencion
                        this.form.SecuenciaEstancia = this.estanciaActual.Secuencia
                        this.form.IdServicio = this.estanciaActual.IdServicio
                        this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
        
                        // seleccionar medico en automatico
                        
                    }
                    // this.getMedicosPorServicio()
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
            this.action = null,
            this.item = null,
            this.index = null,
            this.$refs.EvolucionPrescripcion.clearForm()
        },
    }
}
</script>

<style>

</style>
