<template>
    <v-card outlined>
        <v-card-subtitle>
            DATOS DEL TUTOR
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- doc_tipo -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="documentoTipos"
                        item-value="IdDocIdentidad"
                        item-text="DescripcionLarga"
                        label="Doc.Tipo"
                        v-model="form.paciente.tutor.doc_tipo"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.doc_tipo')"
                        :error-messages="form.errors.get('paciente.tutor.doc_tipo')"
                    ></v-select>
                </v-col>
                <!-- doc_numero -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="number"
                        label="Doc.Tipo"
                        v-model="form.paciente.tutor.doc_numero"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.doc_numero')"
                        :error-messages="form.errors.get('paciente.tutor.doc_numero')"
                    ></v-text-field>
                </v-col>
                <!-- apellido_paterno -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Paterno"
                        v-model="form.paciente.tutor.apellido_paterno"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.apellido_paterno')"
                        :error-messages="form.errors.get('paciente.tutor.apellido_paterno')"
                    ></v-text-field>
                </v-col>
                <!-- apellido_materno -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Materno"
                        v-model="form.paciente.tutor.apellido_materno"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.apellido_materno')"
                        :error-messages="form.errors.get('paciente.tutor.apellido_materno')"
                    ></v-text-field>
                </v-col>
                <!-- primer_nombre -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Primer Nombre"
                        v-model="form.paciente.tutor.primer_nombre"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.primer_nombre')"
                        :error-messages="form.errors.get('paciente.tutor.primer_nombre')"
                    ></v-text-field>
                </v-col>
                <!-- segundo_nombre -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Segundo Nombre"
                        v-model="form.paciente.tutor.segundo_nombre"
                        hide-details="auto"
                        :error="form.errors.has('paciente.tutor.segundo_nombre')"
                        :error-messages="form.errors.get('paciente.tutor.segundo_nombre')"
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