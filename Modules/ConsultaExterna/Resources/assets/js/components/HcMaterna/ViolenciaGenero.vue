<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].Fecha"
                        label="Fecha"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Fecha`)"
                        :error-messages="form.errors.get(`${formProp}.Fecha`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-checkbox dense outlined
                        v-model="form[formProp].FichaTamizaje"
                        label="Ficha Tamizaje"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.FichaTamizaje`)"
                        :error-messages="form.errors.get(`${formProp}.FichaTamizaje`)"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-checkbox dense outlined
                        type="date"
                        v-model="form[formProp].Violencia"
                        label="Violencia"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Violencia`)"
                        :error-messages="form.errors.get(`${formProp}.Violencia`)"
                    ></v-checkbox>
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
            title: 'Violencia/Género',
        }
    }
}
</script>

<style>

</style>