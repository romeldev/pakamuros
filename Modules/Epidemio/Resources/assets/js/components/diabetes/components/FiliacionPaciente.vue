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
                        <v-col cols="4">
                            <v-text-field label="Establecimiento" hide-details="auto" v-model="data.EESS"
                                :error-messages="errors.get('EESS')" readonly dense outlined />
                        </v-col>
                        <v-col cols="4">
                            <v-text-field label="N°Historia" hide-details="auto" v-model="data.NroHistoria"
                                :error-messages="errors.get('NroHistoria')" readonly dense outlined />
                        </v-col>
                        <v-col cols="4">
                            <v-text-field label="N°FICHA" hide-details="auto" v-model="data.NroFicha"
                                :error-messages="errors.get('NroFicha')" readonly dense outlined />
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Nombres" hide-details="auto" v-model="data.ApellidosNombres"
                                :error-messages="errors.get('ApellidosNombres')" readonly dense outlined />
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Sexo" hide-details="auto" v-model="data.Sexo"
                                :error-messages="errors.get('Sexo')" readonly dense outlined />
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="FechaNacimiento" hide-details="auto" v-model="fechaNacimiento" readonly
                                :error-messages="errors.get('readonly')" dense outlined />
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Edad" hide-details="auto" v-model="data.EdadText"
                                :error-messages="errors.get('EdadText')" readonly dense outlined />
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Telefono" v-mask="'#########'" hide-details="auto"
                                v-model="data.Telefono" :error-messages="errors.get('Telefono')" :readonly="readonly"
                                dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="GradoInstruccion" hide-details="auto" v-model="data.GradoInstruccion"
                                :error-messages="errors.get('GradoInstruccion')" :readonly="readonly" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="6">
                            <v-checkbox v-model="data.TieneSeguro" :error-messages="errors.get('TieneSeguro')"
                                label="Tiene seguro?" dense :color="data.TieneSeguro ? 'success' : 'error'"
                                class="custom-checkbox" hide-details>
                            </v-checkbox>
                        </v-col>
                        <v-col cols="6" v-if="data.TieneSeguro">
                            <v-text-field label="Tipo seguro" hide-details="auto" v-model="data.IdTipoSeguro"
                                :error-messages="errors.get('IdTipoSeguro')" :readonly="readonly" dense outlined>
                            </v-text-field>
                        </v-col>
                    </v-row>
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
            title: 'I.- INFORMACION - PACIENTE',
        }
    },

    computed: {
        fechaNacimiento() {
            return this.data.FechaNacimiento ? this.$moment(this.data.FechaNacimiento).format('DD-MM-YYYY') : null;
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
