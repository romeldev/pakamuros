<template>
    <!-- <v-card class="mb-3" outlined>
        <v-card-subtitle>{{ title }}</v-card-subtitle>
        <v-card-text> -->
            <v-row>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="General"
                        v-model="form.EFGeneral"
                        hide-details="auto"
                        :error="form.errors.has('EFGeneral')"
                        :error-messages="form.errors.get('EFGeneral')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Respiratorio"
                        v-model="form.EFRespiratorio"
                        hide-details="auto"
                        :error="form.errors.has('EFRespiratorio')"
                        :error-messages="form.errors.get('EFRespiratorio')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Cardiovascular"
                        v-model="form.EFCardiovascular"
                        hide-details="auto"
                        :error="form.errors.has('EFCardiovascular')"
                        :error-messages="form.errors.get('EFCardiovascular')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Abdomen"
                        v-model="form.EFAbdomen"
                        hide-details="auto"
                        :error="form.errors.has('EFAbdomen')"
                        :error-messages="form.errors.get('EFAbdomen')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Neurológico"
                        v-model="form.EFNeurologico"
                        hide-details="auto"
                        :error="form.errors.has('EFNeurologico')"
                        :error-messages="form.errors.get('EFNeurologico')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Genitourinario"
                        v-model="form.EFGenitourinario"
                        hide-details="auto"
                        :error="form.errors.has('EFGenitourinario')"
                        :error-messages="form.errors.get('EFGenitourinario')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Locomotor"
                        v-model="form.EFLocomotor"
                        hide-details="auto"
                        :error="form.errors.has('EFLocomotor')"
                        :error-messages="form.errors.get('EFLocomotor')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="1" clearable
                        label="Otros"
                        v-model="form.Otros"
                        hide-details="auto"
                        :error="form.errors.has('Otros')"
                        :error-messages="form.errors.get('Otros')"
                    ></v-textarea>
                </v-col>
            </v-row>
        <!-- </v-card-text>
    </v-card> -->
</template>

<script>
export default {
    props: {
        form: { type: Object }
    },

    data() {
        return {
            title: 'EXAMEN FÍSICO'
        }
    }
}
</script>

<style>

</style>
