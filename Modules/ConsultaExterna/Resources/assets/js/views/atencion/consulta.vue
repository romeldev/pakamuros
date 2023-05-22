<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle>
            ANTECEDENTES PERSONALES
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- AntecedentesQuirurgicos -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Quirurgicos"
                        v-model="form.AntecedentesQuirurgicos"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesQuirurgicos')"
                        :error-messages="form.errors.get('AntecedentesQuirurgicos')"
                    ></v-textarea>
                </v-col>

                <!-- AntecedentesPatologicos -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Patologicos"
                        v-model="form.AntecedentesPatologicos"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesPatologicos')"
                        :error-messages="form.errors.get('AntecedentesPatologicos')"
                    ></v-textarea>
                </v-col>

                <!-- AntecedentesObstetricos -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Obstetricos"
                        v-model="form.AntecedentesObstetricos"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesObstetricos')"
                        :error-messages="form.errors.get('AntecedentesObstetricos')"
                    ></v-textarea>
                </v-col>

                <!-- AntecedentesAlergias -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Alergias"
                        v-model="form.AntecedentesAlergias"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesAlergias')"
                        :error-messages="form.errors.get('AntecedentesAlergias')"
                    ></v-textarea>
                </v-col>

                <!-- AntecedentesFamiliares -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Familiares"
                        v-model="form.AntecedentesFamiliares"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesFamiliares')"
                        :error-messages="form.errors.get('AntecedentesFamiliares')"
                    ></v-textarea>
                </v-col>

                <!-- AntecedentesOtros -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="2"
                        label="Otros"
                        v-model="form.AntecedentesOtros"
                        hide-details="auto"
                        :error="form.errors.has('AntecedentesOtros')"
                        :error-messages="form.errors.get('AntecedentesOtros')"
                    ></v-textarea>
                </v-col>
            </v-row>

            <v-row>
                <!-- MotivoConsulta -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined rows="5"
                        label="Motivo de consulta"
                        v-model="form.MotivoConsulta"
                        hide-details="auto"
                        :error="form.errors.has('MotivoConsulta')"
                        :error-messages="form.errors.get('MotivoConsulta')"
                    ></v-textarea>
                </v-col>

                <!-- ExamenClinico -->
                <v-col cols="12" sm="6">
                     <v-textarea dense outlined rows="5"
                        label="Examen Clinico"
                        v-model="form.ExamenClinico"
                        hide-details="auto"
                        :error="form.errors.has('ExamenClinico')"
                        :error-messages="form.errors.get('ExamenClinico')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>


        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="onSubmit" :loading="saving">
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            form: new Form({
                IdAtencion: '',
                AntecedentesQuirurgicos: '',
                AntecedentesPatologicos: '',
                AntecedentesObstetricos: '',
                AntecedentesAlergias: '',
                AntecedentesFamiliares: '',
                AntecedentesOtros: '',

                MotivoConsulta: '',
                ExamenClinico: '',
            }),

            loading: false,
            saving: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            consulta: (state) => state.externa.atencion.consulta,
        }),
    },

    mounted() {
        this.getData()
    },

    methods: {

        async getData() {
            this.loading = true
            try {
                // const {data} = await this.form.get(`/externa/atenciones/${this.atencion.IdAtencion}/consulta`)
                // this.form.fill(data.data)

                const data = await this.$store.dispatch('externa/atencion/getConsulta')
                this.form.fill( JSON.parse(JSON.stringify(this.consulta)) )

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener datos de la consulta')
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            this.saving = true
            try {
                const {data} = await this.form.put(`/externa/atenciones/${this.atencion.IdAtencion}/consulta`)

                this.$store.commit('externa/atencion/SET_CONSULTA', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>