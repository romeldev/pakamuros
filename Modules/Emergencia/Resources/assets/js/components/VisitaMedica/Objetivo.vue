<template>
    <v-card class="mb-3" outlined>
        <v-card-subtitle>{{ title }}</v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="General"
                        v-model="form.Data.Objetivo.EFGeneral"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFGeneral')"
                        :error-messages="form.errors.get('Data.Objetivo.EFGeneral')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Respiratorio"
                        v-model="form.Data.Objetivo.EFRespiratorio"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFRespiratorio')"
                        :error-messages="form.errors.get('Data.Objetivo.EFRespiratorio')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Cardiovascular"
                        v-model="form.Data.Objetivo.EFCardiovascular"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFCardiovascular')"
                        :error-messages="form.errors.get('Data.Objetivo.EFCardiovascular')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Abdomen"
                        v-model="form.Data.Objetivo.EFAbdomen"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFAbdomen')"
                        :error-messages="form.errors.get('Data.Objetivo.EFAbdomen')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Neurologico"
                        v-model="form.Data.Objetivo.EFNeurologico"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFNeurologico')"
                        :error-messages="form.errors.get('Data.Objetivo.EFNeurologico')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Genitourinario"
                        v-model="form.Data.Objetivo.EFGenitourinario"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFGenitourinario')"
                        :error-messages="form.errors.get('Data.Objetivo.EFGenitourinario')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Locomotor"
                        v-model="form.Data.Objetivo.EFLocomotor"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.EFLocomotor')"
                        :error-messages="form.errors.get('Data.Objetivo.EFLocomotor')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense rows="2"
                        label="Otros"
                        v-model="form.Data.Objetivo.Otros"
                        hide-details="auto"
                        :error="form.errors.has('Data.Objetivo.Otros')"
                        :error-messages="form.errors.get('Data.Objetivo.Otros')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object }
    },

    data() {
        return {
            title: 'EXAMEN FISICO'
        }
    }
}
</script>

<style>

</style>
