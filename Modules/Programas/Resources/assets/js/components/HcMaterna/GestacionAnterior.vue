<template>
<div>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6" lg="4">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].Fecha"
                        label="Fecha"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Fecha`)"
                        :error-messages="form.errors.get(`${formProp}.Fecha`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" md="6" lg="4">
                    <v-checkbox dense outlined
                        v-model="form[formProp].PartoIntergenAdecuado"
                        label="Parto Intergen.Adecuado"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.PartoIntergenAdecuado`)"
                        :error-messages="form.errors.get(`${formProp}.PartoIntergenAdecuado`)"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" md="6" lg="4">
                    <v-select dense outlined
                        :items="lactanciaMaternaOpciones"
                        v-model="form[formProp].LactanciaMaterna"
                        label="Lactancia materna"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.LactanciaMaterna`)"
                        :error-messages="form.errors.get(`${formProp}.LactanciaMaterna`)"
                    ></v-select>
                </v-col>

                <v-col cols="12" md="6" lg="4">
                    <v-select dense outlined
                        :items="terminacionOpciones"
                        v-model="form[formProp].Terminacion"
                        label="Terminacion"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Terminacion`)"
                        :error-messages="form.errors.get(`${formProp}.Terminacion`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" md="6" lg="4">
                    <v-select dense outlined
                        :items="tipoAbortoOpciones"
                        v-model="form[formProp].TipoAborto"
                        label="Tipo aborto"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.TipoAborto`)"
                        :error-messages="form.errors.get(`${formProp}.TipoAborto`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" md="6" lg="4">
                    <v-select dense outlined
                        :items="lugarPartoOpciones"
                        v-model="form[formProp].LugarParto"
                        label="Lugar de parto"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.LugarParto`)"
                        :error-messages="form.errors.get(`${formProp}.LugarParto`)"
                    ></v-select>
                </v-col>
              
            </v-row>
        </v-card-text>
    </v-card>

    <v-card outlined class="mt-3">
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-checkbox dense outlined
                        v-model="form[formProp].Captada"
                        label="Captada"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Captada`)"
                        :error-messages="form.errors.get(`${formProp}.Captada`)"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-checkbox dense outlined
                        v-model="form[formProp].ReferidaX"
                        label="Referida X Ag.Comuni"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.ReferidaX`)"
                        :error-messages="form.errors.get(`${formProp}.ReferidaX`)"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</div>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        formProp: {
            type: String,
            required: true
        }
    },

    data() {
        return {
            title: 'Gestacion Anterior',


            lactanciaMaternaOpciones: [
                { value: 1, text: '<1 mes/no hubo' },
                { value: 2, text: '<6 meses' },
                { value: 3, text: '6 meses o mas' },
                { value: 0, text: 'No aplica' },
            ],

            terminacionOpciones: [
                { value: 1, text: 'Parto Vaginal' },
                { value: 2, text: 'Cesaria' },
                { value: 3, text: 'Aborto' },
                { value: 4, text: 'Ectópico' },
                { value: 5, text: 'Aborto Molar' },
                { value: 0, text: 'No Aplica' },
            ],

            tipoAbortoOpciones: [
                { value: 1, text: 'Incompleto' },
                { value: 2, text: 'Completo' },
                { value: 3, text: 'Fustro/Retenido' },
                { value: 4, text: 'Septico' },
                { value: 0, text: 'No Aplica' },
            ],

            lugarPartoOpciones: [
                { value: 1, text: 'EESS' },
                { value: 2, text: 'DOMIC.' },
            ],
        }
    }
}
</script>

<style>

</style>