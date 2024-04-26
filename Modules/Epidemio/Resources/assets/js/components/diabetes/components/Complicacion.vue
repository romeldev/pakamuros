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
                        :false-value="2" :true-value="1" v-model="data.Evaluado" />
                    <hr class="my-2">
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Polineuropatía" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Neuropatia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Retinopatía no proliferativa" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.NoProliferativa" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Retinopatía proliferativa" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.Proliferativa" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Pie diabético (s/amputación)" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.SinAmputacion" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Pie diabético (c/amputación)" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.ConAmputacion" />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row dense>
                        <v-col cols="12">
                            <v-checkbox dense label="Nefrópatia diabética" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.Nefropatia" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. isquemica corazón" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.EnfIsquemica" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. Cerebrovascular" hide-details="auto" class="custom-checkbox"
                                :false-value="0" :true-value="1" v-model="data.EnfCerebroVascular" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Enf. Arterial periférica" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.EnfArterial" />
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense label="Episodios de hipoglicemia (ultimos 6 meses)" hide-details="auto"
                                class="custom-checkbox" :false-value="0" :true-value="1" v-model="data.Hipoglicemia" />
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
export default {
    props: {
        data: {
            type: Object,
        },
        readonly: {
            type: Boolean,
            default: false,
        },
        errors: {
            type: Errors,
            default: () => new Errors(),
        }
    },

    data() {
        return {
            title: 'V.- COMPLICACIONES',
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>
