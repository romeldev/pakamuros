<template>
    <v-card flat>
         <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" auto-grow
                        label="Descripción de Sesión"
                        v-model="form.Anamnesis.MotivoConsulta"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.MotivoConsulta')"
                        :error-messages="form.errors.get('Anamnesis.MotivoConsulta')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <!-- <v-col cols="12">
                    <v-textarea dense outlined rows="1" auto-grow
                        label="Tiempo de enfermedad"
                        v-model="form.Anamnesis.TiempoEnfermedad"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.TiempoEnfermedad')"
                        :error-messages="form.errors.get('Anamnesis.TiempoEnfermedad')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2" auto-grow
                        label="Síntomas y signos"
                        v-model="form.Anamnesis.Relato"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.Relato')"
                        :error-messages="form.errors.get('Anamnesis.Relato')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" auto-grow
                        label="Funciones biológicas"
                        v-model="form.Anamnesis.FuncionesBiologicas"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.FuncionesBiologicas')"
                        :error-messages="form.errors.get('Anamnesis.FuncionesBiologicas')"
                        :readonly="readonly"
                        placeholder="Sueño, diuresis, deyecciones..."
                    ></v-textarea>
                </v-col> -->
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-file-account-outline',
            // title: 'ANAMNESIS',
            title: 'MOTIVO DE SESIÓN',
        }
    },
}
</script>

<style>

</style>
