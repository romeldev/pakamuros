<template>
    <v-row>
        <!-- ANAMNESIS -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <b>ANAMNESIS</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined
                                rows="3"
                                label="Resumen Anamnesis"
                                v-model="form.Cita.ResumenAnamnesis"
                                hide-details="auto"
                                :error="form.errors.has('Cita.ResumenAnamnesis')"
                                :error-messages="form.errors.get('Cita.ResumenAnamnesis')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
        <!-- EXAMEN FÍSICO -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <b>EXAMEN FÍSICO</b>
                </v-card-subtitle>
                <v-card-text>
                    <!-- SignosVitales -->
                    <v-row>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="Temp"
                                v-model="form.Cita.Temperatura"
                                hide-details="auto"
                                :error="form.errors.has('Cita.Temperatura')"
                                :error-messages="form.errors.get('Cita.Temperatura')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="Talla"
                                v-model="form.Cita.Talla"
                                hide-details="auto"
                                :error="form.errors.has('Cita.Talla')"
                                :error-messages="form.errors.get('Cita.Talla')"
                                suffix="m"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="Peso"
                                v-model="form.Cita.Peso"
                                hide-details="auto"
                                :error="form.errors.has('Cita.Peso')"
                                :error-messages="form.errors.get('Cita.Peso')"
                                suffix="Kg"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="PA"
                                placeholder="000/000"
                                v-model="form.Cita.Presion"
                                hide-details="auto"
                                :error="form.errors.has('Cita.Presion')"
                                :error-messages="form.errors.get('Cita.Presion')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="FR"
                                v-model="form.Cita.FrecuenciaRespiratoria"
                                hide-details="auto"
                                :error="form.errors.has('Cita.FrecuenciaRespiratoria')"
                                :error-messages="form.errors.get('Cita.FrecuenciaRespiratoria')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="2">
                            <v-text-field dense outlined
                                label="FC"
                                v-model="form.Cita.FrecuenciaCardiaca"
                                hide-details="auto"
                                :error="form.errors.has('Cita.FrecuenciaCardiaca')"
                                :error-messages="form.errors.get('Cita.FrecuenciaCardiaca')"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined
                                rows="3"
                                label="Resumen Examen Fisico"
                                v-model="form.Cita.ResumenExamenFisico"
                                hide-details="auto"
                                :error="form.errors.has('Cita.ResumenExamenFisico')"
                                :error-messages="form.errors.get('Cita.ResumenExamenFisico')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
export default {
    props: {
        form: { type: Object },
    }
}
</script>

<style>

</style>