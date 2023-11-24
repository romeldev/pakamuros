<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12">
                    <v-checkbox dense outlined
                        v-model="form[formProp].Rubeola"
                        label="Rubeóla"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Rubeola`)"
                        :error-messages="form.errors.get(`${formProp}.Rubeola`)"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12">
                    <v-checkbox dense outlined
                        v-model="form[formProp].HepatitisB"
                        label="Hepatitis B"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.HepatitisB`)"
                        :error-messages="form.errors.get(`${formProp}.HepatitisB`)"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12">
                    <v-checkbox dense outlined
                        v-model="form[formProp].PapilomaVirus"
                        label="Papiloma Virus"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.PapilomaVirus`)"
                        :error-messages="form.errors.get(`${formProp}.PapilomaVirus`)"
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
            title: 'Vac.Previas',
        }
    }
}
</script>

<style>

</style>