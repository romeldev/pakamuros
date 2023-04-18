<template>
    <div>
        <v-card :loading="loading" outlined>
            <v-tabs dense
                v-model="tab"
                centered
                icons-and-text
                show-arrows
            >
                <!-- <v-tabs-slider></v-tabs-slider> -->
                <v-tab
                    v-for="(button, key) in buttons"
                    :key="key"
                    :href="`#tab-${button.value}`"
                >
                    {{ button.text }}
                    <!-- <v-icon>{{ button.icon }}</v-icon> -->
                    <img :src="$imgIcon(button.icon)" width="24" height="24" />
                </v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab" touchless>
                <v-tab-item value="tab-atencion">
                    <EvoForm :form="form"
                        :esPrimeraEvolucion="esPrimeraEvolucion"
                        @click:clear="close()"

                        @click:delete="onDelete"
                        @click:submit="onSubmit"
                        :action="action"
                        :saving="saving"
                        :deleting="deleting"
                    />
                </v-tab-item>
                <v-tab-item value="tab-diagnostico">
                    <EvolucionDiagnosticos
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                    />
                </v-tab-item>
                <v-tab-item value="tab-prescripcion" eager>
                    <EvolucionPrescripcion
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                    />
                </v-tab-item>
                <v-tab-item value="tab-dieta">
                    <EvolucionDietas
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                    />
                </v-tab-item>
                <v-tab-item value="tab-farmacia">
                    <RecetasFarm
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                        :IdMedico="form.IdMedico"

                        :atencion="atencion"
                        :estancia="estanciaActual"
                        :diagnosticos="evolucion.Diagnosticos"
                    />
                </v-tab-item>
                <v-tab-item value="tab-ayudadx">
                    <RecetasServ
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                        :IdMedico="form.IdMedico"

                        :atencion="atencion"
                        :estancia="estanciaActual"
                        :diagnosticos="evolucion.Diagnosticos"
                    />
                </v-tab-item>
                <v-tab-item value="tab-interconsulta">
                    <!-- <Interconsultas
                        :readMode="inReadMode"
                        :IdEvolucion="form.IdEvolucion"
                        :IdAtencion="form.IdAtencion"
                        :IdServicio="form.IdServicio"
                        :IdPaciente="atencion.IdPaciente"
                    /> -->

                    <CommonInterconsultas
                        :IdAtencion="atencion.IdAtencion"
                        :IdPaciente="atencion.IdPaciente"
                        :IdServicio="evolucion.IdServicio"
                        :IdMedicoSolicitante="evolucion.IdMedico"
                        :IdEspecialidadSolicitante="evolucion.IdEspecialidad"
                        :Diagnosticos="evolucion.Diagnosticos"

                        :items="evolucion.Interconsultas"
                        :loading="loading"

                        :IdTipoServicio="2"
                        :IdEvolucion="evolucion.IdEvolucion"
                    />
                </v-tab-item>
            </v-tabs-items>
        </v-card>
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'

import EvoForm from './EvoForm.vue'
import EvolucionPrescripcion from './EvolucionPrescripcion.vue'
import EvolucionDiagnosticos from '../EvolucionDiagnostico/Index.vue'
import EvolucionDietas from '../EvolucionDieta/Index.vue'
import RecetasFarm from '../RecetaFarm/Index.vue'
import RecetasServ from '../RecetaServ/Index.vue'
import Interconsultas from '../Interconsulta/Index.vue'


import CommonInterconsultas from '@moduleCommon/components/Interconsulta/Index.vue'


export default {
    components: {
        EvoForm,
        EvolucionPrescripcion,
        EvolucionDiagnosticos,
        EvolucionDietas,
        RecetasFarm,
        RecetasServ,
        Interconsultas,
        CommonInterconsultas
    },

    data() {
        return {
            dialog: false,
            loading: false,
            tab: 'tab-atencion',

            buttons: [
                {
                    // icon: 'mdi-information',
                    // icon: 'img-clipboard',
                    icon: 'img-medical-report',
                    value: 'atencion',
                    text: 'Atencion'
                },
                {
                    // icon: 'mdi-emoticon-sick-outline',
                    icon: 'img-diagnostico',
                    value: 'diagnostico',
                    text: 'Diagnostico'
                },
                {
                    // icon: 'mdi-prescription',
                    icon: 'img-rx',
                    value: 'prescripcion',
                    text: 'Prescripcion'
                },
                {
                    // icon: 'mdi-food',
                    icon: 'img-dieta',
                    value: 'dieta',
                    text: 'Dieta'
                },
                {
                    // icon: 'mdi-pill',
                    icon: 'img-medicamento',
                    value: 'farmacia',
                    text: 'Farmacia'
                },
                {
                    // icon: 'mdi-water',
                    icon: 'img-rt-pcr-machine',
                    value: 'ayudadx',
                    text: 'Ayuda DX'
                },
                {
                    // icon: 'mdi-handshake',
                    icon: 'img-apreton-manos',
                    value: 'interconsulta',
                    text: 'Interconsulta'
                },
            ],

            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Medico: null,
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



                Motivo: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,


                IdSignoVital: null,
                SignoVital: {},

                // SignosVitales: {
                //     Temp: null,
                //     Presion: null,
                //     Fc: null,
                //     Fr: null,
                //     Sato2: null,
                //     Peso: null,
                //     Talla: null,
                // },
            }),

            action: null,


            saving: false,
            deleting: false,
        }
    },

    computed: {
        ...mapState({
            evolucion: state => state.emergencia.evolucion.form,
            atencion: (state) => state.emergencia.atencion.atencion,
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
            evolucionCero: 'emergencia/atencion/GET_EVOLUCION_CERO',
        }),

        inReadMode() {
            // return false
            return this.action == 'show' || this.action == 'create'
            // return !this.esEvolucionActual
        },

        esPrimeraEvolucion(){
            if(this.action=='create'){
                return this.evoluciones.length==0
            }else {
                return this.form.IdEvolucion == this.evolucionCero.IdEvolucion
            }
        }
    },

    methods: {
        async open({action, item}) {
            this.form.clear()
            this.form.reset()
            this.action = action
            this.dialog = true

            if(action=='create'){
                if(this.evoluciones.length==0 ){
                    console.log('obtener motivo de consulta')
                    this.form.Motivo = this.atencion.Triaje.MotivoConsulta
                }

                this.$store.commit('emergencia/evolucion/RESET_STATE')

                this.form.IdAtencion = this.estanciaActual.IdAtencion
                this.form.IdServicio = this.estanciaActual.IdServicio
                this.form.SecuenciaEstancia = this.estanciaActual.Secuencia
                this.form.Fecha = this.$moment().format('YYYY-MM-DD HH:mm:ss')

                let user = this.$store.getters['GET_USER']
                if(user.medico){
                    this.form.IdMedico = user.medico.IdMedico
                    this.form.Medico = [user.ApellidoPaterno, user.ApellidoMaterno, user.Nombres].join(' ')
                }else{
                    this.form.IdMedico = null
                    this.form.Medico = null
                }
            }else{
                this.loading = true
                const loaded = await this.$store.dispatch('emergencia/evolucion/fetchData', item.IdEvolucion)
                this.loading = false

                if(!loaded){
                    this.$toast('error', 'Error al cargar la evolucion')
                    return
                }

                console.log('this.evolucion', this.evolucion)

                this.form.fill(this.evolucion.data())
                this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM-DDTHH:mm')
            }
        },

        close() {
            if(this.action!='create'){
                this.$emit('onClose')
            }
            this.dialog = false
            this.action = null
            this.form.clear()
            this.form.reset()
            this.$store.commit('emergencia/evolucion/RESET_STATE')
        },


        async onSubmit() {
            // console.log('onSubmit', this.form.data())
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `/emergencia/evoluciones` : `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const { data } = await this.form.submit(method, url)
                // return;
                if (this.action == 'create') {
                    this.$toast('success', 'Evolucion registrada!')
                    // this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.$store.commit('emergencia/atencion/ADD_EVOLUCION', data.data)
                    this.$emit('select:evolucion', data.data)

                    data.data.Fecha = this.$moment(data.data.Fecha).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(data.data)

                    this.$store.commit('emergencia/evolucion/SET_DATA', data.data)

                    this.action = 'edit'
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Evolucion actualizada!')
                    // this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    data.data.Fecha = this.$moment(data.data.Fecha).format('YYYY-MM-DDTHH:mm')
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
                const method = 'DELETE'
                const url = `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const { data } = await this.form.submit(method, url)
                // return;
                this.$toast('success', 'Evolucion eliminada!')
                // this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                this.$store.commit('emergencia/atencion/DELETE_EVOLUCION', this.form.IdEvolucion)
                // Nota: al eliminarse la evolucion de listado del store, el componente EvolucionList se configura en null automaticamente
                // y emite un evente "unselect" que limpia el formulario
                // this.$emit('click:clear')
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
