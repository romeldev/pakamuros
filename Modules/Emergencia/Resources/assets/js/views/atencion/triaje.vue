<template>

    <v-card outlined rounded class="mx-auto" :loading="loading">
        <v-card-title>
            TRIAJE: #{{ form.IdTriaje }}
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6">
                    <v-row>
                        <!-- Temp -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Temperatura"
                                v-model="form.Temp"
                                hide-details="auto"
                                :error="form.errors.has('Temp')"
                                :error-messages="form.errors.get('Temp')"
                                suffix="°C"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Peso -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Peso"
                                v-model="form.Peso"
                                hide-details="auto"
                                :error="form.errors.has('Peso')"
                                :error-messages="form.errors.get('Peso')"
                                suffix="Kg"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Talla -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Talla"
                                v-model="form.Talla"
                                hide-details="auto"
                                :error="form.errors.has('Talla')"
                                :error-messages="form.errors.get('Talla')"
                                suffix="cm"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Pulso -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Pulso"
                                v-model="form.Pulso"
                                hide-details="auto"
                                :error="form.errors.has('Pulso')"
                                :error-messages="form.errors.get('Pulso')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Sato2 -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="SATO2"
                                v-model="form.Sato2"
                                hide-details="auto"
                                :error="form.errors.has('Sato2')"
                                :error-messages="form.errors.get('Sato2')"
                                suffix="%"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Fr -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="F.Respiratoria"
                                v-model="form.Fr"
                                hide-details="auto"
                                :error="form.errors.has('Fr')"
                                :error-messages="form.errors.get('Fr')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Fc -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="F.Cardiaca"
                                v-model="form.Fc"
                                hide-details="auto"
                                :error="form.errors.has('Fc')"
                                :error-messages="form.errors.get('Fc')"
                                readonly
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12" md="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense rows="2"
                                background-color="amber lighten-4"
                                label="Motivo de consulta"
                                v-model="form.MotivoConsulta"
                                hide-details="auto"
                                :error="form.errors.has('MotivoConsulta')"
                                :error-messages="form.errors.get('MotivoConsulta')"
                                readonly
                            ></v-textarea>
                        </v-col>

                        <v-col cols="12">
                            <v-data-table dense
                                :headers="headers"
                                :items="form.diagnosticos"
                                disable-filtering
                                disable-pagination
                                disable-sort
                                hide-default-footer
                                class="elevation-1"
                                outlined
                            >
                            </v-data-table>
                        </v-col>

                    </v-row>
                </v-col>

                
            </v-row>
        </v-card-text>
    </v-card>
        <!-- MotivoAtencion: {{ triaje.MotivoConsulta }} <br> -->
</template>

<script>
export default {
    data() {
        return {
            loading: false,
            form: new Form({
                IdTriaje: null,
                Presion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,

                MotivoConsulta: null,
                diagnosticos: [],
            }),

            headers: [
                { value: 'CodigoDiagnostico', text: 'CODIGO' },
                { value: 'Diagnostico', text: 'DIAGNOSTICO' },
                { value: 'SubclasificacionDx', text: 'TIPO', align: 'center', width: 120 },
                { value: 'actions', text: '' },
            ],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            const data =  await this.$store.dispatch('emergencia/atencion/getTriaje')
            this.loading = false
            this.form.fill(data)

            console.log('form', this.form.data())
        }
    }
}
</script>

<style>

</style>
