<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-select dense outlined
                        :items="grupoOpciones"
                        v-model="form[formProp].Grupo"
                        label="Grupo"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Grupo`)"
                        :error-messages="form.errors.get(`${formProp}.Grupo`)"
                    ></v-select>
                </v-col>
                <v-col cols="12">
                    <v-select dense outlined
                        :items="rhOpciones"
                        v-model="form[formProp].Rh"
                        label="Rh"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Rh`)"
                        :error-messages="form.errors.get(`${formProp}.Rh`)"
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
            title: 'Tipo de Sangre',

            grupoOpciones: [
                'A',
                'B',
                'AB',
                'O',
            ],

            rhOpciones: [
                { value: 1, text: 'Rh(+)' },
                { value: 2, text: 'Rh(-) Sen Desc' },
                { value: 3, text: 'Rh(-) No Desc' },
                { value: 4, text: 'Rh(-) Sen' },
            ]
        }
    }
}
</script>

<style>

</style>