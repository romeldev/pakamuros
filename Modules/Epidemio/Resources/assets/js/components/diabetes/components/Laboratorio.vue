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
                            <v-text-field label="Glicemia (ayunas)" hide-details="auto" v-model="data.Glicemia"
                                :error-messages="errors.get('Glicemia')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Glicemia post prandial" hide-details="auto"
                                v-model="data.GlicemiaPostPrandial" :error-messages="errors.get('GlicemiaPostPrandial')"
                                readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="TTG (2 horas)" hide-details="auto" v-model="data.TTG"
                                :error-messages="errors.get('TTG')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Hemoglobina glicosilada" hide-details="auto"
                                v-model="data.HemoGlicolisada" :error-messages="errors.get('HemoGlicolisada')" readonly
                                dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Hemoglobina glicosilada" hide-details="auto"
                                v-model="data.HemoGlicolisada" :error-messages="errors.get('HemoGlicolisada')" readonly
                                dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Microalbuminuria" hide-details="auto" v-model="data.Microalbuminuria"
                                :error-messages="errors.get('Microalbuminuria')" readonly dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field label="Proteinuria (24 h)" hide-details="auto" v-model="data.Proteinuria"
                                :error-messages="errors.get('Proteinuria')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol LDL" hide-details="auto" v-model="data.ColesterolLDL"
                                :error-messages="errors.get('ColesterolLDL')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol HGL" hide-details="auto" v-model="data.ColesterolHDL"
                                :error-messages="errors.get('ColesterolHDL')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol total" hide-details="auto" v-model="data.ColesterolTotal"
                                :error-messages="errors.get('ColesterolTotal')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Triglicéridos" hide-details="auto" v-model="data.Trigliceridos"
                                :error-messages="errors.get('Trigliceridos')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Creatinina serica" hide-details="auto" v-model="data.CreatininaSerica"
                                :error-messages="errors.get('CreatininaSerica')" readonly dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12">
                    <v-text-field label="Estado del caso al momento de la consulta" hide-details="auto" v-model="data.IdEstatus"
                        :error-messages="errors.get('IdEstatus')" readonly dense outlined />
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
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
            title: 'III.- DATOS DE LABORATORIO',
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
