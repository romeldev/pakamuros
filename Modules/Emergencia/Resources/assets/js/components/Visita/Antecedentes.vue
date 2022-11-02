<template>
    <card-set :title="title">
        <v-card-text>
            <v-row>
                <!-- quirurgicos -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="quirurgicos"
                        v-model="form.quirurgicos"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.quirurgicos')"
                        :error-messages="form.errors.get('antecedentes.quirurgicos')"
                    ></v-textarea>
                </v-col>
                <!-- alergias -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="alergias"
                        v-model="form.alergias"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.alergias')"
                        :error-messages="form.errors.get('antecedentes.alergias')"
                    ></v-textarea>
                </v-col>
                <!-- patologicos -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="patologicos"
                        v-model="form.patologicos"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.patologicos')"
                        :error-messages="form.errors.get('antecedentes.patologicos')"
                    ></v-textarea>
                </v-col>
                <!-- familiares -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="familiares"
                        v-model="form.familiares"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.familiares')"
                        :error-messages="form.errors.get('antecedentes.familiares')"
                    ></v-textarea>
                </v-col>
                <!-- obstetricos -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="obstetricos"
                        v-model="form.obstetricos"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.obstetricos')"
                        :error-messages="form.errors.get('antecedentes.obstetricos')"
                    ></v-textarea>
                </v-col>
                <!-- otros -->
                <v-col cols="12" sm="4">
                    <v-textarea dense outlined rows="2"
                        label="otros"
                        v-model="form.otros"
                        hide-details="auto"
                        :error="form.errors.has('atecedentes.otros')"
                        :error-messages="form.errors.get('antecedentes.otros')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </card-set>
</template>

<script>
export default {
    props: {
        form: { type: Object },
    },

    data() {
        return {
            tab: null,
            title: 'ATECEDENTES',

        }
    },
}
</script>

<style>

</style>
