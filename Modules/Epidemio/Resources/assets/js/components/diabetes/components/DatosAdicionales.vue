<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-select label="MEDICO TRATANTE" hide-details="auto" v-model="data.IdMedicoTratante"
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
                            <v-switch class="ml-4 fix-switch" v-model="data.PuedeEnviar" inset color="success"
                                :label="data.PuedeEnviar ? 'PUEDE ENVIAR A CDC' : 'NO ENVIAR'">
                            </v-switch>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-select label="PROFESIONAL COMPLETO LA FICHA" hide-details="auto"
                                v-model="data.IdUsuarioCompleto" :items="medicos" @change="changeMedicoCompleto()"
                                :error-messages="errors.get('IdUsuarioCompleto')" :readonly="readonly || busy" dense
                                outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colegio" hide-details="auto" v-model="data.ColegioUsuario"
                                v-mask="'###############'" :error-messages="errors.get('ColegioUsuario')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12">
                    <v-textarea label="Observaciones" hide-details="auto" v-model="data.Observaciones" rows="4"
                        :error-messages="errors.get('Observaciones')" :readonly="readonly || busy" dense outlined />
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" text @click="onSave" :loading="busy" :disabled="readonly || busy">
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
import { mapState } from "vuex";
export default {
    props: {
        data: { type: Object },
        idCuenta: { type: Number / String, required: true, },
        readonly: { type: Boolean, default: false, },
        errors: { type: Errors, default: () => new Errors(), }
    },

    data() {
        return {
            busy: false,
            title: 'VII.-DATOS ADICIONALES',
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos || [],
        }),
    },
    methods: {
        changeMedico() {
            let medico = this.medicos.find(m => m.value === this.data.IdMedicoTratante)
            this.data.CmpMedicoTratante = null;
            if (!medico) return;
            this.data.CmpMedicoTratante = medico.Colegiatura

        },
        changeMedicoCompleto() {
            let medico = this.medicos.find(m => m.value === this.data.IdUsuarioCompleto)
            this.data.ColegioUsuario = null;
            if (!medico) return;
            this.data.ColegioUsuario = medico.Colegiatura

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
            } catch (error) {
                this.$toast('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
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
