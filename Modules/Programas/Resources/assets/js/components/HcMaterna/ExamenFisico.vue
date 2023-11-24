<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="examenOpciones"
                        v-model="form[formProp].Clinico"
                        label="Clínico"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Clinico`)"
                        :error-messages="form.errors.get(`${formProp}.Clinico`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="examenOpciones"
                        v-model="form[formProp].Mamas"
                        label="Mamas"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Mamas`)"
                        :error-messages="form.errors.get(`${formProp}.Mamas`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="examenOpciones"
                        v-model="form[formProp].CuelloUterino"
                        label="CuelloUterino"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.CuelloUterino`)"
                        :error-messages="form.errors.get(`${formProp}.CuelloUterino`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="examenOpciones"
                        v-model="form[formProp].Pelvis"
                        label="Pelvis"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Pelvis`)"
                        :error-messages="form.errors.get(`${formProp}.Pelvis`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="examenOpciones"
                        v-model="form[formProp].Odonto"
                        label="Odonto"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Odonto`)"
                        :error-messages="form.errors.get(`${formProp}.Odonto`)"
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
            title: 'Examen Físico',

            examenOpciones: [
                { value: 0 , text: 'Sin Examen' },
                { value: 1 , text: 'Normal' },
                { value: 2 , text: 'Patologico' },
            ]
        }
    }
}
</script>

<style>

</style>