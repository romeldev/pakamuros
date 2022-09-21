<template>
    <v-card outlined>
        <v-card-subtitle>
            DATOS DEL TUTOR
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- TutorTipoDocumento -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="documentoTipos"
                        item-value="IdDocIdentidad"
                        item-text="DescripcionLarga"
                        label="Doc.Tipo"
                        v-model="form.paciente.tutor.TutorTipoDocumento"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorTipoDocumento')"
                        :error-messages="form.errors.get('paciente.tutor.TutorTipoDocumento')"
                    ></v-select>
                </v-col>
                <!-- TutorDocumento -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="number"
                        label="Doc.Tipo"
                        v-model="form.paciente.tutor.TutorDocumento"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorDocumento')"
                        :error-messages="form.errors.get('paciente.tutor.TutorDocumento')"
                    ></v-text-field>
                </v-col>
                <!-- TutorApellidoPaterno -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Paterno"
                        v-model="form.paciente.tutor.TutorApellidoPaterno"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorApellidoPaterno')"
                        :error-messages="form.errors.get('paciente.tutor.TutorApellidoPaterno')"
                    ></v-text-field>
                </v-col>
                <!-- TutorApellidoMaterno -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Materno"
                        v-model="form.paciente.tutor.TutorApellidoMaterno"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorApellidoMaterno')"
                        :error-messages="form.errors.get('paciente.tutor.TutorApellidoMaterno')"
                    ></v-text-field>
                </v-col>
                <!-- TutorPrimerNombre -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Primer Nombre"
                        v-model="form.paciente.tutor.TutorPrimerNombre"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorPrimerNombre')"
                        :error-messages="form.errors.get('paciente.tutor.TutorPrimerNombre')"
                    ></v-text-field>
                </v-col>
                <!-- TutorSegundoNombre -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Segundo Nombre"
                        v-model="form.paciente.tutor.TutorSegundoNombre"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.TutorSegundoNombre')"
                        :error-messages="form.errors.get('paciente.tutor.TutorSegundoNombre')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        documentoTipos: { type: Array, default: () => [] },
    },
}
</script>

<style>

</style>