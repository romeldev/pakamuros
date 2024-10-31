<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- EsMedico -->
                <v-col cols="12">
                    <v-switch dense outlined inset
                        label="Profesional de la salud"
                        v-model="form.EsMedico"
                        hide-details="auto"
                        :error="form.errors.has('EsMedico')"
                        :error-messages="form.errors.get('EsMedico')"
                        :readonly="readonly"
                        :disabled="form.Medico.IdMedico? true: false"
                    ></v-switch>
                </v-col>
            </v-row>
            <v-row v-show="form.EsMedico">
                <!-- IdColegioHis -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="colegios"clearable
                        label="Colegio Prof. (HIS)"
                        v-model="form.Medico.IdColegioHis"
                        hide-details="auto"
                        :error="form.errors.has('Medico.IdColegioHis')"
                        :error-messages="form.errors.get('Medico.IdColegioHis')"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <!-- Colegiatura -->
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        label="Colegiatura" clearable
                        v-model="form.Medico.Colegiatura"
                        hide-details="auto"
                        :error="form.errors.has('Medico.Colegiatura')"
                        :error-messages="form.errors.get('Medico.Colegiatura')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- LoteHis -->
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        label="Lote (HIS)" clearable
                        v-model="form.Medico.LoteHis"
                        hide-details="auto"
                        :error="form.errors.has('Medico.LoteHis')"
                        :error-messages="form.errors.get('Medico.LoteHis')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- IdEspecialidad -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="especialidades"
                        label="Especialidad"
                        v-model="form.Medico.IdEspecialidad"
                        hide-details="auto"
                        :error="form.errors.has('Medico.IdEspecialidad')"
                        :error-messages="form.errors.get('Medico.IdEspecialidad')"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- Rne -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="RNE" clearable
                        v-model="form.Medico.Rne"
                        hide-details="auto"
                        :error="form.errors.has('Medico.Rne')"
                        :error-messages="form.errors.get('Medico.Rne')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Egresado -->
                <!-- <v-col cols="12" sm="6">
                    <v-checkbox dense outlined
                        label="Egresado"
                        v-model="form.Medico.Egresado"
                        hide-details="auto"
                        :error="form.errors.has('Medico.Egresado')"
                        :error-messages="form.errors.get('Medico.Egresado')"
                        :readonly="readonly"
                    ></v-checkbox>
                </v-col> -->

                <!-- Especialidades -->
                <v-col cols="12">
                    <MedicoEspecialidades
                        :form="form"
                        :departamentos="departamentos"
                        ref="MedicoEspecialidades"
                        :readonly="readonly"
                    />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import MedicoEspecialidades from './MedicoEspecialidades.vue'

export default {
    components:{
        MedicoEspecialidades,
    },

    props: {
        readonly: {
            type: Boolean,
            default: false
        },

        colegios: {
            type: Array,
            default: () => []
        },

        departamentos: {
            type: Array,
            default: () => []
        },

        especialidades: {
            type: Array,
            default: () => []
        },

        form: {
            type: Object,
            required: true
        }
    }
}
</script>

<style>

</style>
