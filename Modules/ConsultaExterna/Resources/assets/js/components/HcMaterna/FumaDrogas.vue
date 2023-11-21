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
                        type="number"
                        v-model="form[formProp].NroCigarrosDia"
                        label="N° Cigarros/Día"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NroCigarrosDia`)"
                        :error-messages="form.errors.get(`${formProp}.NroCigarrosDia`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-checkbox dense outlined
                        v-model="form[formProp].Drogas"
                        label="Drogas"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Drogas`)"
                        :error-messages="form.errors.get(`${formProp}.Drogas`)"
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
            title: 'Fuma y Drogas',
        }
    }
}
</script>

<style>

</style>