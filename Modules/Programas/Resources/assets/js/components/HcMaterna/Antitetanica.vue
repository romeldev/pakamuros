<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{ title }}</b>

            <div style="width: 150px" class="ml-5">
                <input type="number"
                    placeholder="N° Dosis Previa"
                    v-model="form[formProp].NroDosisPrevia"
                    :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formProp}.NroDosisPrevia`)
                    }"
                    :title="form.errors.get(`${formProp}.NroDosisPrevia`) || '' "
                >
            </div>

        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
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

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
