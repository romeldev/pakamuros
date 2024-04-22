<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-text-field label="Nombres" hide-details="auto" v-model="paciente.ApellidosNombres" readonly dense
                        outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N° Historia" hide-details="auto" v-model="paciente.NumeroHistoria" readonly
                        dense outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="N° Archivo" hide-details="auto" v-model="paciente.NumeroArchivo" readonly dense
                        outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="FechaNacimiento" hide-details="auto" v-model="fechaNacimiento" readonly dense
                        outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Edad" hide-details="auto" v-model="paciente.EdadText" readonly dense
                        outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Sexo" hide-details="auto" v-model="paciente.Sexo" readonly dense
                        outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Telefono" v-mask="'#########'" hide-details="auto" v-model="paciente.Telefono"
                        :readonly="readonly" dense outlined></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field label="GradoInstruccion" hide-details="auto" v-model="paciente.GradoInstruccion"
                        :readonly="readonly" dense outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-checkbox v-model="paciente.TieneSeguro" label="Tiene seguro?" dense
                        :color="paciente.TieneSeguro ? 'success' : 'error'" class="custom-checkbox" hide-details>
                    </v-checkbox>
                </v-col>
                <v-col cols="6" v-if="paciente.TieneSeguro">
                    <v-text-field label="Tipo seguro" hide-details="auto" v-model="paciente.IdTipoSeguro"
                        :readonly="readonly" dense outlined>
                    </v-text-field>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { readonly } from 'vue';

export default {
    props: {
        paciente: {
            type: Object,
        },
        readonly: {
            type: Boolean,
            default: false,
        }
    },

    data() {
        return {
            title: 'I.- INFORMACION - PACIENTE',
        }
    },

    computed: {
        fechaNacimiento() {
            return this.paciente.FechaNacimiento ? this.$moment(this.paciente.FechaNacimiento).format('DD-MM-YYYY') : null;
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
