<template>
    <v-card flat>
         <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <!-- <v-divider class="ma-0"></v-divider> -->
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2" clearable
                        label="Motivo de consulta"
                        v-model="form.Anamnesis.MotivoConsulta"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.MotivoConsulta')"
                        :error-messages="form.errors.get('Anamnesis.MotivoConsulta')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" clearable
                        label="Tiempo de enfermedad"
                        v-model="form.Anamnesis.TiempoEnfermedad"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.TiempoEnfermedad')"
                        :error-messages="form.errors.get('Anamnesis.TiempoEnfermedad')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="3" clearable
                        label="Relato"
                        v-model="form.Anamnesis.Relato"
                        hide-details="auto"
                        :error="form.errors.has('Anamnesis.Relato')"
                        :error-messages="form.errors.get('Anamnesis.Relato')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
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
            icon: 'mdi-clipboard-edit-outline',
            title: 'ANAMNESIS',
        }
    },
}
</script>

<style>

</style>
