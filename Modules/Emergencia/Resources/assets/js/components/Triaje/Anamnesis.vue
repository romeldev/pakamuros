<template>
    <v-card flat>
        <v-card-text>
            <!-- General -->
            <v-card flat>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Motivo de Consulta"
                                v-model="form.MotivoConsulta"
                                hide-details="auto"
                                :error="form.errors.has('MotivoConsulta')"
                                :error-messages="form.errors.get('MotivoConsulta')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Tiempo de Enfermedad"
                                v-model="form.TiempoEnfermedad"
                                hide-details="auto"
                                :error="form.errors.has('TiempoEnfermedad')"
                                :error-messages="form.errors.get('TiempoEnfermedad')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Relato"
                                v-model="form.Relato"
                                hide-details="auto"
                                :error="form.errors.has('Relato')"
                                :error-messages="form.errors.get('Relato')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Atencedentes"
                                v-model="form.Antecedentes"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes')"
                                :error-messages="form.errors.get('Antecedentes')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <!-- Examen Fisico -->
            <v-card class="mb-3" outlined>
                <v-card-subtitle>Examen Fisico</v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="General"
                                v-model="form.EFGeneral"
                                hide-details="auto"
                                :error="form.errors.has('EFGeneral')"
                                :error-messages="form.errors.get('EFGeneral')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Respiratorio"
                                v-model="form.EFRespiratorio"
                                hide-details="auto"
                                :error="form.errors.has('EFRespiratorio')"
                                :error-messages="form.errors.get('EFRespiratorio')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Cardiovascular"
                                v-model="form.EFCardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('EFCardiovascular')"
                                :error-messages="form.errors.get('EFCardiovascular')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Abdomen"
                                v-model="form.EFAbdomen"
                                hide-details="auto"
                                :error="form.errors.has('EFAbdomen')"
                                :error-messages="form.errors.get('EFAbdomen')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Neurologico"
                                v-model="form.EFNeurologico"
                                hide-details="auto"
                                :error="form.errors.has('EFNeurologico')"
                                :error-messages="form.errors.get('EFNeurologico')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Genitorurinario"
                                v-model="form.EFGenitorurinario"
                                hide-details="auto"
                                :error="form.errors.has('EFGenitorurinario')"
                                :error-messages="form.errors.get('EFGenitorurinario')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Locomotor"
                                v-model="form.EFLocomotor"
                                hide-details="auto"
                                :error="form.errors.has('EFLocomotor')"
                                :error-messages="form.errors.get('EFLocomotor')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="1"
                                label="Otros"
                                v-model="form.EFOtros"
                                hide-details="auto"
                                :error="form.errors.has('EFOtros')"
                                :error-messages="form.errors.get('EFOtros')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <!-- Evolucion -->
            <v-card class="mb-0" outlined>
                <!-- <v-card-subtitle>Evolucion</v-card-subtitle> -->
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense rows="3"
                                label="Evolucion"
                                v-model="form.Evolucion"
                                hide-details="auto"
                                :error="form.errors.has('Evolucion')"
                                :error-messages="form.errors.get('Evolucion')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            default: () => {}
        },
    },
}
</script>

<style>

</style>
