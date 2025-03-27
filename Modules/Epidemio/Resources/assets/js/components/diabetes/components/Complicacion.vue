<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>

            <v-row dense>
                <v-col cols="12">
                    <v-checkbox dense label="El caso fue evaluado?" hide-details="auto" class="custom-checkbox"
                        :error-messages="errors.get('Evaluado')" color="success" :false-value="2" :true-value="1"
                        v-model="data.Evaluado" />
                    <hr class="my-2">
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Polineuropatía" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Neuropatia')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Neuropatia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Retinopatía no proliferativa" hide-details="auto" color="success"
                                class="custom-checkbox" :error-messages="errors.get('NoProliferativa')" :false-value="0"
                                :true-value="1" v-model="data.NoProliferativa" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Retinopatía proliferativa" hide-details="auto" color="success"
                                class="custom-checkbox" :error-messages="errors.get('Proliferativa')" :false-value="0"
                                :true-value="1" v-model="data.Proliferativa" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Pie diabético (s/amputación)" hide-details="auto" color="success"
                                class="custom-checkbox" :error-messages="errors.get('SinAmputacion')" :false-value="0"
                                :true-value="1" v-model="data.SinAmputacion" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Pie diabético (c/amputación)" hide-details="auto" color="success"
                                class="custom-checkbox" :error-messages="errors.get('ConAmputacion')" :false-value="0"
                                :true-value="1" v-model="data.ConAmputacion" />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Nefrópatia diabética" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('Nefropatia')" color="success" :false-value="0"
                                :true-value="1" v-model="data.Nefropatia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. isquemica corazón" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('EnfIsquemica')" color="success" :false-value="0"
                                :true-value="1" v-model="data.EnfIsquemica" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. Cerebrovascular" hide-details="auto" class="custom-checkbox"
                                :error-messages="errors.get('EnfCerebroVascular')" color="success" :false-value="0"
                                :true-value="1" v-model="data.EnfCerebroVascular" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. Arterial periférica" hide-details="auto" color="success"
                                class="custom-checkbox" :error-messages="errors.get('EnfArterial')" :false-value="0"
                                :true-value="1" v-model="data.EnfArterial" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Episodios de hipoglicemia (ultimos 6 meses)" hide-details="auto"
                                color="success" class="custom-checkbox" :error-messages="errors.get('Hipoglicemia')"
                                :false-value="0" :true-value="1" v-model="data.Hipoglicemia" />
                        </v-col>
                    </v-row>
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
            title: 'V.- COMPLICACIONES',
        }
    },
    methods: {
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/complicacion`, params)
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
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
