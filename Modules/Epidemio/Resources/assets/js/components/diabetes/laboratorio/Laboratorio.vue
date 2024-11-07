<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field label="Glicemia (ayunas)" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.Glicemia" :error-messages="errors.get('Glicemia')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Glicemia post prandial" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.GlicemiaPostPrandial" :error-messages="errors.get('GlicemiaPostPrandial')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="TTG (2 horas)" hide-details="auto" suffix="mg/dL" v-model="data.TTG" clearable
                                :error-messages="errors.get('TTG')" :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Hemoglobina glicosilada" hide-details="auto" suffix="%" clearable
                                v-model="data.HemoGlicolisada" :error-messages="errors.get('HemoGlicolisada')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Microalbuminuria" hide-details="auto" suffix="mg/24 horas" clearable
                                v-model="data.Microalbuminuria" :error-messages="errors.get('Microalbuminuria')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Proteinuria (24 h)" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.Proteinuria" :error-messages="errors.get('Proteinuria')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field label="Colesterol LDL" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.ColesterolLDL" :error-messages="errors.get('ColesterolLDL')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol HGL" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.ColesterolHDL" :error-messages="errors.get('ColesterolHDL')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Colesterol total" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.ColesterolTotal" :error-messages="errors.get('ColesterolTotal')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Triglicéridos" hide-details="auto" suffix="mg/dL" clearable
                                v-model="data.Trigliceridos" :error-messages="errors.get('Trigliceridos')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Creatinina serica" hide-details="auto" suffix="g/24 horas" clearable
                                v-model="data.CreatininaSerica" :error-messages="errors.get('CreatininaSerica')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-select label="Estado del caso al momento de la consulta" hide-details="auto" clearable
                                v-model="data.IdEstadoCaso" :items="estadosCasos" :error-messages="errors.get('IdEstadoCaso')"
                                :readonly="readonly || busy" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="9" md="10">
                    <v-btn color="error" outlined @click="fetchCuenta" :loading="busy" :block="$vuetify.breakpoint.xsOnly">
                        <v-icon left>mdi-cloud-arrow-down-outline</v-icon>
                        CONSULTAR DATOS DE CUENTA
                    </v-btn>
                </v-col>
                <v-col cols="12" sm="3" md="2" align="right">
                    <v-btn color="purple" dark @click="onSave" :block="$vuetify.breakpoint.xsOnly" :loading="busy" :disabled="readonly">
                        Guardar
                    </v-btn>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
import { mapState, mapActions, mapGetters } from "vuex";
export default {
    data() {
        return {
            busy: false,
            title: 'III.- DATOS DE LABORATORIO',
        }
    },

    computed: {
        ...mapState({
            estadosCasos: state => state.epidemio.diabetes.meta.EstadosCasos || [],
            data: state => state.epidemio.diabetes.form.Laboratorio || {},
            idCuenta: state => state.epidemio.diabetes.form.IdCuentaAtencion,
            errors: state => state.epidemio.diabetes.form.errors || new Errors(),
        }),
        ...mapGetters({
            altered: 'epidemio/diabetes/altered',
        }),
        canEdit() {
            this.$can('Diabetes', 'M')
        },
        canCreate() {
            this.$can('Diabetes', 'C')
        },
        readonly() {
            return false;
            return this.busy || !this.canEdit || !this.canCreate
        },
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
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/laboratorio`, params)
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
                let params = { service: 'diabetesLaboratorioByCuenta' }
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
