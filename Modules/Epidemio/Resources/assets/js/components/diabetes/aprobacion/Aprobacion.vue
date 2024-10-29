<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-autocomplete label="MEDICO TRATANTE" hide-details="auto" v-model="data.IdMedicoTratante"
                                :items="medicos" @change="changeMedico()"
                                :error-messages="errors.get('IdMedicoTratante')" :readonly="readonly || busy" dense
                                outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="CMP" hide-details="auto" v-model="data.CmpMedicoTratante"
                                v-mask="'###############'" :error-messages="errors.get('CmpMedicoTratante')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-switch class="ml-2 mt-n2 fix-switch" v-model="data.PuedeEnviar" inset color="success"
                                :label="data.PuedeEnviar ? 'PUEDE ENVIAR A CDC' : 'NO ENVIAR'">
                            </v-switch>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-autocomplete label="PROFESIONAL COMPLETO LA FICHA" hide-details="auto"
                                v-model="data.IdProfesionalCompleto" :items="medicos"
                                @change="changeProfesionalCompleto()"
                                :error-messages="errors.get('IdProfesionalCompleto')" :readonly="readonly || busy" dense
                                outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete label="COLEGIO PROF.(HIS)" hide-details="auto"
                                v-model="data.IdColegioProfCompleto" :items="colegios"
                                :error-messages="errors.get('IdColegioProfCompleto')" :readonly="readonly || busy" dense
                                outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="COLEGIATURA PROF" hide-details="auto" v-model="data.ColegiaturaProf"
                                v-mask="'###############'" :error-messages="errors.get('ColegiaturaProf')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12">
                    <v-textarea label="Observaciones" hide-details="auto" v-model="data.Observaciones" rows="4"
                        :error-messages="errors.get('Observaciones')" :readonly="readonly || busy" dense outlined />
                </v-col>
                <v-col cols="12" sm="10">
                    <v-btn color="error" :block="$vuetify.breakpoint.xsOnly" outlined @click="fetchCuenta" :loading="busy" :disabled="readonly">
                        <v-icon left>mdi-cloud-arrow-down-outline</v-icon>
                        CONSULTAR DATOS DE CUENTA
                    </v-btn>
                </v-col>
                <v-col cols="12" sm="2" align="right">
                    <v-btn color="purple" :block="$vuetify.breakpoint.xsOnly" dark @click="onSave" :loading="busy" :disabled="readonly || busy">
                        Guardar
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <v-btn color="error" outlined @click="fetchCuenta" :loading="busy" :disabled="readonly">
                <v-icon left>mdi-cloud-arrow-down-outline</v-icon>
                CONSULTAR DATOS DE CUENTA
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn color="purple" text @click="onSave" :loading="busy" :disabled="readonly || busy">
                Guardar
            </v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
import { Errors } from 'vform';
import { mapState, mapActions } from "vuex";
export default {
    props: {
        readonly: { type: Boolean, default: false, },
    },

    data() {
        return {
            busy: false,
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos || [],
            colegios: state => state.epidemio.diabetes.meta.HisColegios || [],
            data: state => state.epidemio.diabetes.form.DatosAdicionales || {},
            idCuenta: state => state.epidemio.diabetes.form.IdCuentaAtencion,
            errors: state => state.epidemio.diabetes.form.errors || new Errors(),
        }),
    },
    methods: {
        ...mapActions({
            resetDataOriginal: "epidemio/diabetes/resetDataOriginal",
        }),
        changeMedico() {
            let medico = this.medicos.find(m => m.value === this.data.IdMedicoTratante)
            this.data.CmpMedicoTratante = null;
            if (!medico) return;
            this.data.CmpMedicoTratante = medico.Colegiatura

        },
        changeProfesionalCompleto() {
            let medico = this.medicos.find(m => m.value === this.data.IdProfesionalCompleto)
            this.data.ColegiaturaProf = null;
            this.data.IdColegioProfCompleto = null;
            this.data.ColegiaturaProf = null;
            if (!medico) return;
            this.data.ColegiaturaProf = medico.Colegiatura
            this.data.IdColegioProfCompleto = medico.IdColegioHIS
            this.data.ColegiaturaProf = medico.Colegiatura

        },
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                console.log(params)
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/adicionales`, params)
                this.data.fill(data);
                this.$toast('success', 'Datos de consulta guardados!')
                this.$emit('success', this.data)
                this.resetDataOriginal()
            } catch (error) {
                this.$toast('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false
            }
        },
        async fetchCuenta() {
            try {
                this.busy = true
                let params = { service: 'diabetesAprobacionByCuenta' }
                params.params = { IdCuenta: this.idCuenta }
                const { data } = await this.$fetchCommon('/epidemio/common', params);
                this.data.fill(data);
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false
            }
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
