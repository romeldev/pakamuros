<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="6">
                    <v-text-field :label="control ? 'Fecha Control' : 'Fecha Captación'" hide-details="auto"
                        v-model="data.FechaCaptacion" :error-messages="errors.get('FechaCaptacion')" type="date"
                        :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-select label="Tipo caso" hide-details="auto" v-model="data.IdTipoCaso" :items="tiposCasos"
                        :error-messages="errors.get('IdTipoCaso')" :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Tiempo enfermedad años" hide-details="auto" v-model="data.TiempoEnfAnios"
                        v-mask="'##'" :error-messages="errors.get('TiempoEnfAnios')" :readonly="readonly || busy" dense
                        outlined />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Tiempo enfermedad meses" hide-details="auto" v-model="data.TiempoEnfMeses"
                        v-mask="'##'" :error-messages="errors.get('TiempoEnfMeses')" :readonly="readonly || busy" dense
                        outlined />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-select label="Tipo diabetes" hide-details="auto" v-model="data.IdTipoDiabetes"
                        :items="tiposDiabetes" @change="changeTipoDiabetes()"
                        :error-messages="errors.get('IdTipoDiabetes')" :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Otro tipo diabetes" hide-details="auto" v-model="data.OtroTipoDiabetes"
                        :disabled="data.IdTipoDiabetes != 7" :error-messages="errors.get('OtroTipoDiabetes')"
                        :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Peso corporal" type="number" hide-details="auto" v-model="data.Peso"
                        :error-messages="errors.get('Peso')" :readonly="readonly || busy" dense outlined suffix="Kg." />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Talla" type="number" hide-details="auto" v-model="data.Talla"
                        :error-messages="errors.get('Talla')" :readonly="readonly || busy" dense outlined
                        suffix="cm." />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field label="Perímetro de cintura" hide-details="auto" v-model="data.PerimetroCintura"
                        :error-messages="errors.get('PerimetroCintura')" :readonly="readonly || busy" dense outlined
                        suffix="cm." />
                </v-col>
                <v-col cols="6" sm="3">
                    <v-text-field :label="`P.A ${rangeStr(vnPS)}/${rangeStr(vnPD)}`" hide-details="auto"
                        v-model="data.Presion" :error-messages="errors.get('Presion')" :readonly="readonly || busy"
                        dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N°Consultas por diabetes (Últimos 12 meses)" hide-details="auto"
                        v-model="data.NroConsultas" :error-messages="errors.get('NroConsultas')" v-mask="'###'"
                        :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N°Hospitalizaciones por diabetes (Últimos 12 meses)" hide-details="auto"
                        v-model="data.NroHospi" :error-messages="errors.get('NroHospi')" v-mask="'###'"
                        :readonly="readonly || busy" dense outlined />
                </v-col>
            </v-row>

        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="onSave" :loading="busy" :disabled="readonly">
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import { Errors } from 'vform';
export default {
    props: {
        data: { type: Object },
        idCuenta: { type: Number / String, required: true, },
        control: { type: Boolean, default: false, },
        readonly: { type: Boolean, default: false, },
        errors: { type: Errors, default: () => new Errors(), }
    },

    data() {
        return {
            busy: false,
            PESO: 1,    //no
            TALLA: 2,   //no
            PS: 4,
            PD: 5,
            TEMP: 6,
            FC: 7,
            FR: 8,
            PULSO: 9,
            SAT: 10,
        }
    },

    computed: {
        ...mapState({
            tiposCasos: state => state.epidemio.diabetes.meta.TiposCasos || [],
            tiposDiabetes: state => state.epidemio.diabetes.meta.TiposDiabetes || [],
            valoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),
        title() {
            return this.control ? 'II.- CONTROL' : 'II.- CAPTACIÓN'
        },

        edadDias() {
            let tipoEdad = this.data.IdTipoEdad
            let edad = this.isNull(this.data.Edad) ? 0 : parseInt(this.data.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) { //anios
                    return edad * 365
                }
                if (tipoEdad == 2) { //mes
                    return edad * 30
                }
                if (tipoEdad == 3) { //dias
                    return edad
                }
            }
            return 0
        },
        _valoresNormales() {
            const IdTipoSexo = parseInt(this.data.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.valoresNormales.filter(x => {
                const EdadFinalEnDia = x.EdadFinalEnDia != null ? x.EdadFinalEnDia : EdadDias300Anios

                const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

                const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

                return matchSexo && matchEdad
            })
        },
        vnPS() { return this.getValorNormal(this.PS) },
        vnPD() { return this.getValorNormal(this.PD) },
        vnFR() { return this.getValorNormal(this.FR) },
        vnFC() { return this.getValorNormal(this.FC) },
        vnSAT() { return this.getValorNormal(this.SAT) },
        vnPulso() { return this.getValorNormal(this.PULSO) },
        vnTemp() { return this.getValorNormal(this.TEMP) },
    },
    methods: {
        changeTipoDiabetes() {
            this.data.OtroTipoDiabetes = null;
        },

        rangeStr(vn, dev = false) {
            let range = this.rangeArr(vn)

            if (dev) {
                console.log({ vn, range })
            }

            if (range.length > 0) {
                return '[' + range.join(' - ') + ' ]'
            }
            return ''
        },

        rangeArr(vn) {
            let range = []
            if (vn) {
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        getValorNormal(key) {
            let range = []
            let item = this._valoresNormales.find(x => x.IdTriajeVariable == key) || null
            return item
        },
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/captacion`, params)
                this.data.fill(data);
                this.$toast('success', 'Datos de consulta guardados!')
                this.$emit('success', this.data)
            } catch (error) {
                this.$toast('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false
            }
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
