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
                        :items="meta.tiposDocumentos.filter(x => [1, 3].includes(x.value))"
                        label="Tipo Documento"
                        v-model="form.Responsable.IdTipoDocumento"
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
                        v-model="form.Responsable.NumeroDocumento"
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
                        v-model="form.Responsable.IdTipoPersonal"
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
                        v-model="form.Responsable.Colegiatura"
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
                        :value="form.Responsable.ApellidosNombres"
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
                        v-model="form.Responsable.IdEspecialidad"
                        hide-details="auto"
                        :error="form.errors.has('Responsable.IdEspecialidad')"
                        :error-messages="form.errors.get('Responsable.IdEspecialidad')"
                        :readonly="readonly"
                        :clearable="clearable"
                    ></v-autocomplete>
                </v-col>

                <!-- Rne -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="RNE"
                        v-model="form.Responsable.Rne"
                        hide-details="auto"
                        :error="form.errors.has('Responsable.Rne')"
                        :error-messages="form.errors.get('Responsable.Rne')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- EsEgresado -->
                <v-col cols="12" sm="6" md="4">
                    <v-checkbox dense outlined
                        class="custom-checkbox"
                        label="Es egresado"
                        :true-value="0"
                        :false-value="1"
                        v-model="form.Responsable.EsEgresado"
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
        clearable: { type: Boolean, default: false },
    },
}
</script>

<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }

</style>
