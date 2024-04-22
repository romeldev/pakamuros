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
                    <v-text-field label="FechaCapacitación" hide-details="auto" v-model="capacitacion.FechaCap" readonly dense
                        outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tipo caso" hide-details="auto" v-model="capacitacion.IdTipoCaso" readonly dense
                        outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tiempo enfermedad años" hide-details="auto" v-model="capacitacion.TiempoEnfAnios"
                        readonly dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tiempo enfermedad meses" hide-details="auto" v-model="capacitacion.TiempoEnfMeses"
                        readonly dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Tipo diabetes" hide-details="auto" v-model="capacitacion.IdTipoDiabetes" readonly dense
                        outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Otro tipo diabetes" hide-details="auto" v-model="capacitacion.OtroTipoDiabetes"
                        readonly dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Peso" v-mask="'##.##'" hide-details="auto" v-model="capacitacion.Peso"
                        :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="12">
                    <v-text-field label="Talla" v-mask="'##.##'" hide-details="auto" v-model="capacitacion.Talla"
                        :readonly="readonly" dense outlined />
                </v-col>
                <v-col cols="6">
                    <v-checkbox v-model="capacitacion.TieneSeguro" label="Tiene seguro?" dense
                        :color="capacitacion.TieneSeguro ? 'success' : 'error'" class="custom-checkbox" hide-details>
                    </v-checkbox>
                </v-col>
                <v-col cols="6" v-if="capacitacion.TieneSeguro">
                    <v-text-field label="Tipo seguro" hide-details="auto" v-model="capacitacion.IdTipoSeguro"
                        :readonly="readonly" dense outlined>
                    </v-text-field>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        capacitacion: {
            type: Object,
        },
        readonly: {
            type: Boolean,
            default: false,
        }
    },

    data() {
        return {
            title: 'II.- FECHA DE CAPTACIÓN',
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
