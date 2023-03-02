<template>

    <v-card outlined>
        <v-card-subtitle>
            <v-icon left>mdi-help-circle</v-icon>
            <span>ANAMNESIS</span>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Motivo de Consulta"
                        v-model="form.Motivo"
                        hide-details="auto"
                        :error="form.errors.has('Motivo')"
                        :error-messages="form.errors.get('Motivo')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Tiempo de Enfermedad"
                        v-model="form.TiempoEnfermedad"
                        hide-details="auto"
                        :error="form.errors.has('TiempoEnfermedad')"
                        :error-messages="form.errors.get('TiempoEnfermedad')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Relato"
                        v-model="form.Relato"
                        hide-details="auto"
                        :error="form.errors.has('Relato')"
                        :error-messages="form.errors.get('Relato')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Antecedentes"
                        v-model="form.Antecedentes"
                        hide-details="auto"
                        :error="form.errors.has('Antecedentes')"
                        :error-messages="form.errors.get('Antecedentes')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
    },

    data() {
        return {

        }
    },

    computed: {

    },

    methods: {

    }
}
</script>

<style>

</style>
