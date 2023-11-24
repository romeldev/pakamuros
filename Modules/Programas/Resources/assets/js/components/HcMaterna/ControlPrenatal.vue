<template>
    <v-card outlined>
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
                <!-- Fecha -->
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Fecha y Hora de Control"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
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
            <v-btn class="primary mr-3" @click="onSave()" :loading="saving"> Guardar </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },
        controlGestante: {
            type: Object,
            required: true,
        },
        readonly: {
            type: Boolean,
        },
    },
    data() {
        return {
            form: new Form({
                Fecha: null,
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

            saving: false,
        }
    },

    watch: {
        controlGestante: {
            deep: true,
            immediate: true,
            handler: function (value) {
                if(value) {
                    this.form.fill(value.ControlPrenatal)
                }
            },
        },
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/programas/controles-gestantes/${this.atencion.IdAtencion}/control`)
                
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al guardar los datos basales')
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>

<style>

</style>