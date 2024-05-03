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
                    <v-text-field label="FechaCapacitación" hide-details="auto" v-model="data.FechaCap"
                        :error-messages="errors.get('FechaCap')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-select label="Tipo caso" hide-details="auto" v-model="data.IdTipoCaso" :items="tiposCasos"
                        :error-messages="errors.get('IdTipoCaso')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tiempo enfermedad años" hide-details="auto" v-model="data.TiempoEnfAnios"
                        :error-messages="errors.get('TiempoEnfAnios')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tiempo enfermedad meses" hide-details="auto" v-model="data.TiempoEnfMeses"
                        :error-messages="errors.get('TiempoEnfMeses')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-select label="Tipo diabetes" hide-details="auto" v-model="data.IdTipoDiabetes" :items="tiposDiabetes" @change="changeTipoDiabetes()"
                        :error-messages="errors.get('IdTipoDiabetes')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Otro tipo diabetes" hide-details="auto" v-model="data.OtroTipoDiabetes" :disabled="data.IdTipoDiabetes != 7"
                        :error-messages="errors.get('OtroTipoDiabetes')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="4">
                    <v-text-field label="Peso corporal(Kg.)" v-mask="'##.##'" hide-details="auto" v-model="data.Peso"
                        :error-messages="errors.get('Peso')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="4">
                    <v-text-field label="Talla(m/cm)" v-mask="'##.##'" hide-details="auto" v-model="data.Talla"
                        :error-messages="errors.get('Talla')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="4">
                    <v-text-field label="Perímetro de cintura(cm.)" hide-details="auto" v-model="data.PerimetroCintura"
                        :error-messages="errors.get('PerimetroCintura')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="4">
                    <v-text-field label="PA sistólica" hide-details="auto" v-model="data.PASistolica"
                        :error-messages="errors.get('PASistolica')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="4">
                    <v-text-field label="PA diastólica" hide-details="auto" v-model="data.PADiastolica"
                        :error-messages="errors.get('PADiastolica')" :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N°Consultas por diabetes (Últimos 12 meses)" hide-details="auto"
                        v-model="data.NroConsultas" :error-messages="errors.get('NroConsultas')" :readonly="readonly"
                        dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N°Hospitalizaciones por diabetes (Últimos 12 meses)" hide-details="auto"
                        v-model="data.NroHospi" :error-messages="errors.get('NroHospi')" :readonly="readonly" dense
                        outlined />
                </v-col>
                <v-col cols="4">
                    <v-checkbox v-model="data.TieneSeguro" :error-messages="errors.get('TieneSeguro')"
                        label="Tiene seguro?" dense :color="data.TieneSeguro ? 'success' : 'error'"
                        class="custom-checkbox" hide-details>
                    </v-checkbox>
                </v-col>
                <v-col cols="4" v-if="data.TieneSeguro">
                    <v-text-field label="Tipo seguro" hide-details="auto" v-model="data.IdTipoSeguro"
                        :error-messages="errors.get('IdTipoSeguro')" :readonly="readonly" dense outlined>
                    </v-text-field>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import { Errors } from 'vform';
export default {
    props: {
        data: {
            type: Object,
        },
        readonly: {
            type: Boolean,
            default: false,
        },
        errors: {
            type: Errors,
            default: () => new Errors(),
        }
    },

    data() {
        return {
            title: 'II.- FECHA DE CAPTACIÓN',
        }
    },

    computed: {
        ...mapState({
            tiposCasos: state => state.epidemio.diabetes.meta.TiposCasos || [],
            tiposDiabetes: state => state.epidemio.diabetes.meta.TiposDiabetes || [],
        }),
    },
    methods:{
        changeTipoDiabetes(){
            this.data.OtroTipoDiabetes = null;
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
