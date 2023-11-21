<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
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
                        v-model="form[formProp].Duda"
                        label="Duda"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Duda`)"
                        :error-messages="form.errors.get(`${formProp}.Duda`)"
                    ></v-checkbox>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].EcoFecha"
                        label="Eco.Fecha"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.EcoFecha`)"
                        :error-messages="form.errors.get(`${formProp}.EcoFecha`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].EcoEgSem"
                        label="Eco.EG (sem)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.EcoEgSem`)"
                        :error-messages="form.errors.get(`${formProp}.EcoEgSem`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].Fpp"
                        label="Fecha probable de parto"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Fpp`)"
                        :error-messages="form.errors.get(`${formProp}.Fpp`)"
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
            title: 'Fecha ultima menstruación',
        }
    }
}
</script>

<style>

</style>