<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-checkbox dense label="Tratamiento no medicamentoso" hide-details="auto" class="custom-checkbox"
                        :false-value="0" :true-value="1" v-model="data.TratamientoNoMed"
                        :error-messages="errors.get('TratamientoNoMed')" @change="changeTratamiento()" />
                </v-col>
                <v-col cols="12">
                    <v-checkbox dense label="Tratamiento medicamentoso" hide-details="auto" class="custom-checkbox"
                        :false-value="1" :true-value="0" v-model="data.TratamientoNoMed"
                        :error-messages="errors.get('TratamientoNoMed')" />
                    <hr class="my-2">
                </v-col>
                <v-col cols="12" sm="6" v-if="!data.TratamientoNoMed">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Metformina" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Metformina" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Sulfolinurea" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Sulfolinurea" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Inhibidores DPP-IV" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.InhibidoresDPP4" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulinas humanas" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.InsulinaHuman" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulinas análogas" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.InsulinaAnalogas" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina glargina 100" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Glargina100" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina glargina 300" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Glargina300" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina lyspro" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Lyspro" />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6" v-if="!data.TratamientoNoMed">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina glusilina" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Glusilina" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina aspart" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Aspart" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Insulina deglude" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Deglude" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Glitazonas" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Glitazonas" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Glifozinas" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Glifozinas" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Agonistas de receptores GLP 1" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.Agonistas" />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Otros" hide-details="auto" v-model="data.OtroTratamiento"
                                :error-messages="errors.get('OtroTratamiento')" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field label="Tiempo tratamiento años" hide-details="auto" v-model="data.TiempoAnios"
                        :error-messages="errors.get('TiempoAnios')" dense outlined />
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field label="Tiempo tratamiento meses" hide-details="auto" v-model="data.TiempoMeses"
                        :error-messages="errors.get('TiempoMeses')" dense outlined />
                </v-col>
                <v-col cols="12" sm="6">
                    <v-checkbox dense label="Recibión educación en diabetes" hide-details="auto" class="custom-checkbox"
                        :error-messages="errors.get('Educacion')" :false-value="2" :true-value="1"
                        v-model="data.Educacion" />
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select label="Cumplimiento del tratamiento" hide-details="auto" v-model="data.IdIndicador"
                        :items="indicadores" :error-messages="errors.get('IdIndicador')" dense outlined />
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
            indicadores: state => state.epidemio.diabetes.meta.IndicadoresCumplimientos || [],
            data: state => state.epidemio.diabetes.form.Tratamiento || {},
            idCuenta: state => state.epidemio.diabetes.form.IdCuentaAtencion,
            errors: state => state.epidemio.diabetes.form.errors || new Errors(),
        }),
    },
    methods: {
        ...mapActions({
            resetDataOriginal: "epidemio/diabetes/resetDataOriginal",
        }),
        changeTratamiento() {
            if (this.data.TratamientoNoMed == 1) {
                this.data.Metformina = 0;
                this.data.Sulfolinurea = 0;
                this.data.InhibidoresDPP4 = 0;
                this.data.InsulinaHuman = 0;
                this.data.InsulinaAnalogas = 0;
                this.data.Glargina100 = 0;
                this.data.Glargina300 = 0;
                this.data.Lyspro = 0;
                this.data.Glusilina = 0;
                this.data.Aspart = 0;
                this.data.Deglude = 0;
                this.data.Glitazonas = 0;
                this.data.Glifozinas = 0;
                this.data.Agonistas = 0;
                this.data.OtroTratamiento = '';
            }
        },
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                console.log(params)
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/tratamiento`, params)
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
                let params = { service: 'diabetesTratamientoByCuenta' }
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
