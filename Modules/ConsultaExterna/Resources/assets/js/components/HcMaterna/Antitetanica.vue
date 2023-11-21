<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NroDosisPrevia"
                        label="N° Dosis Previa"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NroDosisPrevia`)"
                        :error-messages="form.errors.get(`${formProp}.NroDosisPrevia`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Dosis1Mg"
                        label="Dosis #1 (Mes Gest.)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Dosis1Mg`)"
                        :error-messages="form.errors.get(`${formProp}.Dosis1Mg`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="dosisAplicOpciones"
                        v-model="form[formProp].Dosis1Aplic"
                        label="Dosis #1 (Aplic.)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Dosis1Aplic`)"
                        :error-messages="form.errors.get(`${formProp}.Dosis1Aplic`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Dosis2Mg"
                        label="Dosis #2 (Mes Gest.)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Dosis2Mg`)"
                        :error-messages="form.errors.get(`${formProp}.Dosis2Mg`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="dosisAplicOpciones"
                        v-model="form[formProp].Dosis2Aplic"
                        label="Dosis #2 (Aplic.)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Dosis2Aplic`)"
                        :error-messages="form.errors.get(`${formProp}.Dosis2Aplic`)"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        formProp: {
            type: String,
            required: true
        }
    },

    data() {
        return {
            title: 'Antitetánica',

            dosisAplicOpciones: [
                { value: 1, text: 'Sin dosis' },
                { value: 2, text: 'No aplica' },
            ]
        }
    }
}
</script>

<style>

</style>