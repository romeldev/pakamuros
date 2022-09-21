<template>
    <v-card outlined>
        <v-card-subtitle>
            DATOS DE LA HISTORIA CLÍNICA
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdDocIdentidad -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="documentoTipos"
                        item-value="IdDocIdentidad"
                        item-text="DescripcionLarga"
                        label="Doc.Tipo"
                        v-model="form.paciente.historia.IdDocIdentidad"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.IdDocIdentidad')"
                        :error-messages="form.errors.get('paciente.historia.IdDocIdentidad')"
                    ></v-select>
                </v-col>
                <!-- NroDocumento -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="number"
                        label="Doc.Tipo"
                        v-model="form.paciente.historia.NroDocumento"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.NroDocumento')"
                        :error-messages="form.errors.get('paciente.historia.NroDocumento')"
                    ></v-text-field>
                </v-col>
                

                <!-- IdTipoNumeracion -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="historiaTipos"
                        item-value="IdTipoNumeracion"
                        item-text="DescripcionLarga"
                        type="number"
                        label="Tipo"
                        v-model="form.paciente.historia.IdTipoNumeracion"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.IdTipoNumeracion')"
                        :error-messages="form.errors.get('paciente.historia.IdTipoNumeracion')"
                    ></v-select>
                </v-col>
                <!-- NroHistoriaClinica -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Numero"
                        v-model="form.paciente.historia.NroHistoriaClinica"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.NroHistoriaClinica')"
                        :error-messages="form.errors.get('paciente.historia.NroHistoriaClinica')"
                        :disabled="!esHistoriaManual"
                    ></v-text-field>
                </v-col>
                <!-- FechaCreacion -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="date"
                        label="Fecha creacion"
                        v-model="form.paciente.historia.FechaCreacion"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.FechaCreacion')"
                        :error-messages="form.errors.get('paciente.historia.FechaCreacion')"
                        :disabled="!esHistoriaManual"
                    ></v-text-field>
                </v-col>
                <!-- nn -->
                <v-col cols="12" sm="6" md="4">
                    <v-checkbox dense
                        label="No Identificado"
                        v-model="form.paciente.historia.nn"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.nn')"
                        :error-messages="form.errors.get('paciente.historia.nn')"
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
        documentoTipos: { type: Array, default: () => [] },
        historiaTipos: { type: Array, default: () => [] },
    },

    computed: {
        esHistoriaManual() {
            return this.form.paciente.historia.IdTipoNumeracion=='2'
        }
    }

}
</script>

<style>

</style>