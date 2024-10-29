<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Hipertensión Arterial" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('HipertensionArt')" color="success" :false-value="0"
                                :true-value="1" v-model="data.HipertensionArt" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Obesidad" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Obesidad')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Obesidad" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Dislipidemia" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Dislipidemia')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Dislipidemia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Anemia" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Anemia')" color="success" :false-value="0" :true-value="1"
                                v-model="data.Anemia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Higado Graso" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('HigadoGraso')" color="success" :false-value="0"
                                :true-value="1" v-model="data.HigadoGraso" />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. Tiroidea" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('EnfTiroidea')" color="success" :false-value="0"
                                :true-value="1" v-model="data.EnfTiroidea" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Tuberculosis" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Tuberculosis')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Tuberculosis" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Fuma Actualmente" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Tabaquismo')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Tabaquismo" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Cáncer" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Cancer')" color="success" :false-value="0" :true-value="1"
                                v-model="data.Cancer" />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Tipo Cáncer" hide-details="auto" v-model="data.OtroCancer"
                                :error-messages="errors.get('OtroCancer')" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12">
                    <v-text-field label="Otra" hide-details="auto" v-model="data.OtraComorbilidad"
                        :error-messages="errors.get('OtraComorbilidad')" dense outlined />
                </v-col>
                <v-col cols="12" sm="10">
                    <v-btn color="error" outlined @click="fetchCuenta" :block="$vuetify.breakpoint.xsOnly" :loading="busy" :disabled="readonly">
                        <v-icon left>mdi-cloud-arrow-down-outline</v-icon>
                        CONSULTAR DATOS DE CUENTA
                    </v-btn>
                </v-col>
                <v-col cols="12" sm="2" align="right">
                    <v-btn color="purple" dark :block="$vuetify.breakpoint.xsOnly" @click="onSave" :loading="busy" :disabled="readonly || busy">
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
import { mapState, mapActions } from "vuex";
import { Errors } from 'vform';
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
            data: state => state.epidemio.diabetes.form.Comorbilidad || {},
            idCuenta: state => state.epidemio.diabetes.form.IdCuentaAtencion,
            errors: state => state.epidemio.diabetes.form.errors || new Errors(),
        }),
    },
    methods: {
        ...mapActions({
            resetDataOriginal: "epidemio/diabetes/resetDataOriginal",
        }),
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/comorbilidad`, params)
                this.data.fill(data);
                this.$toast('success', 'Datos de consulta guardados!')
                this.$emit('success', this.data)
                this.resetDataOriginal()
            } catch (error) {
                this.$toast2('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false
            }
        },
        getColor(value) {
            return this.isNull(value) ? '' : (value == 1 ? 'success' : 'error');
        },
        async fetchCuenta() {
            try {
                this.busy = true
                let params = { service: 'diabetesComorbilidadByCuenta' }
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
