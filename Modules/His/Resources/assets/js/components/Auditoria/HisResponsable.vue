<template>
    <v-card outlined>
        <v-card-subtitle>
            <b>Responsable de la atención</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- <pre>{{ form.Responsable }}</pre> -->
                <!-- IdTipoDocumento -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        disabled
                        
                        label="Tipo Documento"
                        hide-details="auto"
                        :error="form.errors.has('Responsable.IdTipoDocumento')"
                        :error-messages="form.errors.get('Responsable.IdTipoDocumento')"
                        :readonly="readonly"
                    ></v-select>
                </v-col>

                <!-- NumeroDocumento -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        disabled
                        label="N° Documento"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.NumeroDocumento')"
                        :error-messages="form.errors.get('Responsable.NumeroDocumento')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- IdTipoPersonal -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="meta.tiposPersonal"
                        label="Tipo de personal"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.IdTipoPersonal')"
                        :error-messages="form.errors.get('Responsable.IdTipoPersonal')"
                        :readonly="readonly"
                    ></v-select>
                </v-col>

                <!-- Colegiatura -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="Colegiatura"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.Colegiatura')"
                        :error-messages="form.errors.get('Responsable.Colegiatura')"
                        disabled
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- Apellidos y Nombres -->
                <v-col cols="12" sm="6" md="8">
                    <v-text-field dense outlined
                        label="Apellidos y Nombres"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.IdEmpleado')"
                        :error-messages="form.errors.get('Responsable.IdEmpleado')"
                        disabled
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- IdEspecialidad -->
                <v-col cols="12" sm="6" md="4">
                    <v-autocomplete dense outlined clearable
                        :items="meta.especialidades"
                        label="Especialidad"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.IdEspecialidad')"
                        :error-messages="form.errors.get('Responsable.IdEspecialidad')"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>

                <!-- Rne -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="RNE"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.Rne')"
                        :error-messages="form.errors.get('Responsable.Rne')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- EsEgresado -->
                <v-col cols="12" sm="6" md="4">
                    <v-checkbox dense outlined
                        clearable
                        label="Es egresado"
                        :true-value="0"
                        :false-value="1"

                        hide-details="auto"
                        :error="form.errors.has('Responsable.EsEgresado')"
                        :error-messages="form.errors.get('Responsable.EsEgresado')"
                        :readonly="readonly"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        meta: { type: Object },
        readonly: { type: Boolean, default: false },
    },
}
</script>

<style>

</style>
