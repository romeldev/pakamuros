<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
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
                                :error-messages="errors.get('Anemia')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Anemia" />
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
                                :error-messages="errors.get('Cancer')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Cancer" />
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
export default {
    props: {
        data: { type: Object, },
        idCuenta: { type: Number / String, required: true, },
        readonly: { type: Boolean, default: false, },
        errors: { type: Errors, default: () => new Errors(), }
    },

    data() {
        return {
            busy: false,
            title: 'IV.- COMORBILIDAD',
        }
    },
    methods: {
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/comorbilidad`, params)
                this.data._fill(data);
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
        },
        getColor(value) {
            return this.isNull(value) ? '' : (value == 1 ? 'success' : 'error');
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
