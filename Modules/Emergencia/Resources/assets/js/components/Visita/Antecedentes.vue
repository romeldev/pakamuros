<template>
    <v-card outlined>
        <v-card-subtitle>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <!-- {{ _antecedentes }} -->
            <v-row>
                <v-col cols="12" sm="4">
                    <b>Quirúrgicos:</b> <br>
                    <span>{{ _antecedentes.antecedQuirurgico }}</span>
                </v-col>
                <v-col cols="12" sm="4">
                    <b>Alergias:</b> <br>
                    <span>{{ _antecedentes.antecedAlergico }}</span>
                </v-col>
                <v-col cols="12" sm="4">
                    <b>Patológicos:</b> <br>
                    <span>{{ _antecedentes.antecedPatologico }}</span>
                </v-col>
                <v-col cols="12" sm="4">
                    <b>Familiares:</b> <br>
                    <span>{{ _antecedentes.antecedFamiliar }}</span>
                </v-col>
                <v-col cols="12" sm="4">
                    <b>Obstetricos:</b> <br>
                    <span>{{ _antecedentes.antecedObstetrico }}</span>
                </v-col>
                <v-col cols="12" sm="4">
                    <b>Otros:</b> <br>
                    <span>{{ _antecedentes.antecedentes }}</span>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        Paciente: { type: Object, default: () => {} },
    },

    data() {
        return {
            title: 'ATECEDENTES',
        }
    },

    computed: {
        _antecedentes() {
            return this.Paciente.datosAdicionales || {}
        }
    }
}
</script>

<style>

</style>
