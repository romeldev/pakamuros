<template>
    <v-row no-gutters>
        <v-col cols="12" sm="3" md="2">
            <v-list dense class="py-0">
                <v-list-item-group
                    v-model="tab"
                    active-class="border-item-group-materno"
                    color="cyan"
                    :mandatory="tabMandatory"
                >
                    <v-list-item
                        v-for="(control, i) in controles"
                        :key="`menu-${i}`"
                    >
                        <v-list-item-content>
                            <v-list-item-title>
                                Control #{{ control.Numero }}

                                <v-chip x-small outlined
                                    color="error"
                                    class="ml-3"
                                    v-if="control.IdControl == consulta.IdControlGestante"
                                >actual</v-chip>

                            </v-list-item-title>
                            <v-list-item-subtitle>{{ $moment(control.FechaHoraControl).format('DD/MM/YYYY') }}</v-list-item-subtitle>
                        </v-list-item-content>
                    </v-list-item>
                </v-list-item-group>
            </v-list>
        </v-col>
        <v-col cols="12" sm="9" md="10">
            <v-card outlined tile>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <LeyendaControl />
                    <v-spacer></v-spacer>
                    <!-- <v-btn class="primary" small @click="onSubmit()"> Guardar </v-btn> -->
                </v-card-subtitle>
                <v-card-text>
                    <!-- bloque 1 -->
                    <v-row>
                        <!-- Numero -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="N° CPN"
                                v-model="form.Numero"
                                hide-details="auto"
                                :error="form.errors.has('Numero')"
                                :error-messages="form.errors.get('Numero')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- FechaHoraControl -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha y Hora de Control"
                                v-model="form.FechaHoraControl"
                                hide-details="auto"
                                :error="form.errors.has('FechaHoraControl')"
                                :error-messages="form.errors.get('FechaHoraControl')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- EgSem -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="EG (sem.)"
                                v-model="form.EgSem"
                                hide-details="auto"
                                :error="form.errors.has('EgSem')"
                                :error-messages="form.errors.get('EgSem')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- EgSem -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="EG (dias)"
                                v-model="form.EgDia"
                                hide-details="auto"
                                :error="form.errors.has('EgDia')"
                                :error-messages="form.errors.get('EgDia')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 2 -->
                    <v-row>
                        <!-- PesoMadre -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Peso"
                                v-model="form.PesoMadre"
                                hide-details="auto"
                                :error="form.errors.has('PesoMadre')"
                                :error-messages="form.errors.get('PesoMadre')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Temperatura -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Temperatura"
                                v-model="form.Temperatura"
                                hide-details="auto"
                                :error="form.errors.has('Temperatura')"
                                :error-messages="form.errors.get('Temperatura')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- PresionArterial -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Presion"
                                v-model="form.PresionArterial"
                                hide-details="auto"
                                :error="form.errors.has('PresionArterial')"
                                :error-messages="form.errors.get('PresionArterial')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- PulsoMaterno -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Pulso"
                                v-model="form.PulsoMaterno"
                                hide-details="auto"
                                :error="form.errors.has('PulsoMaterno')"
                                :error-messages="form.errors.get('PulsoMaterno')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 3 -->
                    <v-row>
                        <!-- AlturaUterina -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Altura Uterina"
                                v-model="form.AlturaUterina"
                                hide-details="auto"
                                :error="form.errors.has('AlturaUterina')"
                                :error-messages="form.errors.get('AlturaUterina')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Situacion -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Situación"
                                v-model="form.Situacion"
                                hide-details="auto"
                                :error="form.errors.has('Situacion')"
                                :error-messages="form.errors.get('Situacion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Prestacion -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Prestación"
                                v-model="form.Prestacion"
                                hide-details="auto"
                                :error="form.errors.has('Prestacion')"
                                :error-messages="form.errors.get('Prestacion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Posicion -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Posición"
                                v-model="form.Posicion"
                                hide-details="auto"
                                :error="form.errors.has('Posicion')"
                                :error-messages="form.errors.get('Posicion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 4 -->
                    <v-row>
                        <!-- Fcf -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="F.C.F"
                                v-model="form.Fcf"
                                hide-details="auto"
                                :error="form.errors.has('Fcf')"
                                :error-messages="form.errors.get('Fcf')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- MovFetal -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Mov.Fetal"
                                v-model="form.MovFetal"
                                hide-details="auto"
                                :error="form.errors.has('MovFetal')"
                                :error-messages="form.errors.get('MovFetal')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- ProteinuriaCualitativa -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Proteinuria Cualitativa"
                                v-model="form.ProteinuriaCualitativa"
                                hide-details="auto"
                                :error="form.errors.has('ProteinuriaCualitativa')"
                                :error-messages="form.errors.get('ProteinuriaCualitativa')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Edema -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Edema"
                                v-model="form.Edema"
                                hide-details="auto"
                                :error="form.errors.has('Edema')"
                                :error-messages="form.errors.get('Edema')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 5 -->
                    <v-row>
                        <!-- RefrejoOsteotendinoso -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Refrejo Osteotendinoso"
                                v-model="form.RefrejoOsteotendinoso"
                                hide-details="auto"
                                :error="form.errors.has('RefrejoOsteotendinoso')"
                                :error-messages="form.errors.get('RefrejoOsteotendinoso')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- ExamenPezon -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Examen Pezon"
                                v-model="form.ExamenPezon"
                                hide-details="auto"
                                :error="form.errors.has('ExamenPezon')"
                                :error-messages="form.errors.get('ExamenPezon')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- IndicFierroAcFolico -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Indic. Fierro/Ac.Folico"
                                v-model="form.IndicFierroAcFolico"
                                hide-details="auto"
                                :error="form.errors.has('IndicFierroAcFolico')"
                                :error-messages="form.errors.get('IndicFierroAcFolico')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- ConsumoFe -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Consumo Fe"
                                v-model="form.ConsumoFe"
                                hide-details="auto"
                                :error="form.errors.has('ConsumoFe')"
                                :error-messages="form.errors.get('ConsumoFe')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 6 -->
                    <v-row>
                        <!-- IndicCalcio -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Indic. Calcio"
                                v-model="form.IndicCalcio"
                                hide-details="auto"
                                :error="form.errors.has('IndicCalcio')"
                                :error-messages="form.errors.get('IndicCalcio')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- IndicAcFolico -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Indic. Ac.Folico"
                                v-model="form.IndicAcFolico"
                                hide-details="auto"
                                :error="form.errors.has('IndicAcFolico')"
                                :error-messages="form.errors.get('IndicAcFolico')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- OrientConsej -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Orient.Consej."
                                v-model="form.OrientConsej"
                                hide-details="auto"
                                :error="form.errors.has('OrientConsej')"
                                :error-messages="form.errors.get('OrientConsej')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Psicoprofilaxis -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Psicoprofilaxis"
                                v-model="form.Psicoprofilaxis"
                                hide-details="auto"
                                :error="form.errors.has('Psicoprofilaxis')"
                                :error-messages="form.errors.get('Psicoprofilaxis')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 7 -->
                    <v-row>
                        <!-- EgEcoControl -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="EG de Eco.Control"
                                v-model="form.EgEcoControl"
                                hide-details="auto"
                                :error="form.errors.has('EgEcoControl')"
                                :error-messages="form.errors.get('EgEcoControl')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- PerfilBiofisico -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Perfil Biofisico"
                                v-model="form.PerfilBiofisico"
                                hide-details="auto"
                                :error="form.errors.has('PerfilBiofisico')"
                                :error-messages="form.errors.get('PerfilBiofisico')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- FechaCita -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                type="date"
                                label="Cita"
                                v-model="form.FechaCita"
                                hide-details="auto"
                                :error="form.errors.has('FechaCita')"
                                :error-messages="form.errors.get('FechaCita')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- VisitaDomiciliaria -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Visita Domiciliaria"
                                v-model="form.VisitaDomiciliaria"
                                hide-details="auto"
                                :error="form.errors.has('VisitaDomiciliaria')"
                                :error-messages="form.errors.get('VisitaDomiciliaria')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                    <!-- bloque 8 -->
                    <v-row>
                        <!-- PlanParto -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Plan Parto"
                                v-model="form.PlanParto"
                                hide-details="auto"
                                :error="form.errors.has('PlanParto')"
                                :error-messages="form.errors.get('PlanParto')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Acompaniante -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                label="Acompaniante"
                                v-model="form.Acompaniante"
                                hide-details="auto"
                                :error="form.errors.has('Acompaniante')"
                                :error-messages="form.errors.get('Acompaniante')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- Observaciones -->
                        <v-col cols="12" sm="12" md="6">
                            <v-textarea dense outlined rows="1"
                                label="Observaciones"
                                v-model="form.Observaciones"
                                hide-details="auto"
                                :error="form.errors.has('Observaciones')"
                                :error-messages="form.errors.get('Observaciones')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn class="primary mr-3" small @click="onSubmit()" :loading="saving"> Guardar </v-btn>
                </v-card-actions>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex';
import LeyendaControl from './LeyendaControl.vue';

export default {
    components: {
        LeyendaControl
    },

    props: {
        menuTab: {
            type: undefined,
        }
    },

    data() {
        return {
            tab: null,
            icon: 'mdi-list-box',
            title: 'CONTROL',
            saving: false,

            form: new Form({
                IdControl: null,
                IdPeriodo: null,
                IdAtencion: null,
                Numero: null,
                FechaHoraControl: null,
                EgSem: null,
                EgDia: null,

                PesoMadre: null,
                Temperatura: null,
                PresionArterial: null,
                PulsoMaterno: null,
                AlturaUterina: null,

                Situacion: null,
                Prestacion: null,
                Posicion: null,
                Fcf: null,

                MovFetal: null,
                ProteinuriaCualitativa: null,
                Edema: null,
                RefrejoOsteotendinoso: null,
                ExamenPezon: null,

                IndicFierroAcFolico: null,
                ConsumoFe: null,
                IndicCalcio: null,
                IndicAcFolico: null,

                OrientConsej: null,
                Psicoprofilaxis: null,
                EgEcoControl: null,
                PerfilBiofisico: null,

                FechaCita: null,
                VisitaDomiciliaria: null,
                PlanParto: null,
                Acompaniante: null,

                Observaciones: null,
            }),


            tabMandatory: true,
        }
    },

    mounted() {
        this.selectInitControl()
    },

    watch: {
        tab: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value!==null && value!==undefined){
                    const data = JSON.parse(JSON.stringify(this.controles[value]))
                    data.FechaHoraControl = data.FechaHoraControl? this.$moment(data.FechaHoraControl).format('YYYY-MM-DD\THH:mm'): null
                    data.FechaCita = data.FechaCita? this.$moment(data.FechaCita).format('YYYY-MM-DD'): null
                    this.form.fill(data)
                }else{
                    this.form.reset()
                    this.form.clear()
                }
            }
        },

        controlesLoaded: {
            inmediate: true,
            handler(value) {
                this.selectInitControl()
            }
        }
    },

    computed: {
        ...mapState({
            periodo: state => state.externa.atencion.gestantePeriodo,
            controles: state => state.externa.atencion.gestanteControles,
            controlesLoaded: state => state.externa.atencion.gestanteControlesLoaded,
            consulta: state => state.externa.atencion.consulta,
        }),

        tabControl() {
            return this.controles[this.tab] || null
        },

        readonly(){
            return false
        },
    },

    methods: {
        selectInitControl() {
            if(this.controlesLoaded===true) {
                const index = this.controles.findIndex(control => control.IdControl == this.consulta.IdControlGestante)
                this.tab = index >= 0? index: null
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/externa/gestante-controles/${this.form.IdControl}`)
                this.$toast('success', 'Datos guardados!')
                this.$store.commit('externa/atencion/SET_UPDATE_CONTROL', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos del control')
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>
    .border-item-group-materno {
        border: 2px dashed orange;
    }
</style>