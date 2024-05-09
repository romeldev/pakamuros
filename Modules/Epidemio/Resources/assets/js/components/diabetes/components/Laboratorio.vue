<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field label="Glicemia (ayunas)" hide-details="auto" suffix="mg/dL"
                                v-model="data.Glicemia" :error-messages="errors.get('Glicemia')" :readonly="readonly"
                                dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Glicemia post prandial" hide-details="auto" suffix="mg/dL"
                                v-model="data.GlicemiaPostPrandial" :error-messages="errors.get('GlicemiaPostPrandial')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="TTG (2 horas)" hide-details="auto" suffix="mg/dL" v-model="data.TTG"
                                :error-messages="errors.get('TTG')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Hemoglobina glicosilada" hide-details="auto" suffix="%"
                                v-model="data.HemoGlicolisada" :error-messages="errors.get('HemoGlicolisada')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Microalbuminuria" hide-details="auto" suffix="mg/24 horas"
                                v-model="data.Microalbuminuria" :error-messages="errors.get('Microalbuminuria')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Proteinuria (24 h)" hide-details="auto" suffix="mg/dL"
                                v-model="data.Proteinuria" :error-messages="errors.get('Proteinuria')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field label="Colesterol LDL" hide-details="auto" suffix="mg/dL"
                                v-model="data.ColesterolLDL" :error-messages="errors.get('ColesterolLDL')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol HGL" hide-details="auto" suffix="mg/dL"
                                v-model="data.ColesterolHDL" :error-messages="errors.get('ColesterolHDL')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol total" hide-details="auto" suffix="mg/dL"
                                v-model="data.ColesterolTotal" :error-messages="errors.get('ColesterolTotal')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Triglicéridos" hide-details="auto" suffix="mg/dL"
                                v-model="data.Trigliceridos" :error-messages="errors.get('Trigliceridos')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Creatinina serica" hide-details="auto" suffix="g/24 horas"
                                v-model="data.CreatininaSerica" :error-messages="errors.get('CreatininaSerica')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12">
                    <v-select label="Estado del caso al momento de la consulta" hide-details="auto"
                        v-model="data.IdEstatus" :items="estadosCasos" :error-messages="errors.get('IdEstatus')"
                        :readonly="readonly" dense outlined />
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
import { mapState } from "vuex";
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
            title: 'III.- DATOS DE LABORATORIO',
        }
    },

    computed: {
        ...mapState({
            estadosCasos: state => state.epidemio.diabetes.meta.EstadosCasos || [],
        }),
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
