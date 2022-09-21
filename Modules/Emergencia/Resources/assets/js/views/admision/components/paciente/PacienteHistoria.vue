<template>
    <v-card outlined>
        <v-card-subtitle>
            DATOS DE LA HISTORIA CLÍNICA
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
                        v-model="form.paciente.historia.doc_tipo"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.doc_tipo')"
                        :error-messages="form.errors.get('paciente.historia.doc_tipo')"
                    ></v-select>
                </v-col>
                <!-- doc_numero -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="number"
                        label="Doc.Tipo"
                        v-model="form.paciente.historia.doc_numero"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.doc_numero')"
                        :error-messages="form.errors.get('paciente.historia.doc_numero')"
                    ></v-text-field>
                </v-col>
                

                <!-- tipo -->
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="historiaTipos"
                        item-value="IdTipoNumeracion"
                        item-text="DescripcionLarga"
                        type="number"
                        label="Tipo"
                        v-model="form.paciente.historia.tipo"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.tipo')"
                        :error-messages="form.errors.get('paciente.historia.tipo')"
                    ></v-select>
                </v-col>
                <!-- numero -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Numero"
                        v-model="form.paciente.historia.numero"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.numero')"
                        :error-messages="form.errors.get('paciente.historia.numero')"
                        :disabled="!esHistoriaManual"
                    ></v-text-field>
                </v-col>
                <!-- fecha_creacion -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="date"
                        label="Fecha creacion"
                        v-model="form.paciente.historia.fecha_creacion"
                        hide-details="auto"
                        :error="form.errors.has('paciente.historia.fecha_creacion')"
                        :error-messages="form.errors.get('paciente.historia.fecha_creacion')"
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
            return this.form.paciente.historia.tipo=='2'
        }
    }

}
</script>

<style>

</style>