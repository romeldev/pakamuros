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
                        v-model="form[formProp].Peso"
                        label="Peso"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Peso`)"
                        :error-messages="form.errors.get(`${formProp}.Peso`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        v-model="form[formProp].Talla"
                        label="Talla"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Talla`)"
                        :error-messages="form.errors.get(`${formProp}.Talla`)"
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
            title: 'Peso y Talla',
        }
    }
}
</script>

<style>

</style>