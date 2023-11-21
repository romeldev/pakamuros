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
                <v-col cols="12">
                    <v-text-field dense outlined
                        v-model="form[formProp].DxCodigo"
                        label="CIE-10"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.DxCodigo`)"
                        :error-messages="form.errors.get(`${formProp}.DxCodigo`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].DxDescripcion"
                        label="Diagnóstico"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.DxDescripcion`)"
                        :error-messages="form.errors.get(`${formProp}.DxDescripcion`)"
                    ></v-text-field>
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
            title: 'Hospitalización',
        }
    }
}
</script>

<style>

</style>