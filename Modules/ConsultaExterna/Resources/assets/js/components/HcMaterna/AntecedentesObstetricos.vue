<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Gestas"
                        label="Gestas"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Gestas`)"
                        :error-messages="form.errors.get(`${formProp}.Gestas`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Abortos"
                        label="Abortos"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Abortos`)"
                        :error-messages="form.errors.get(`${formProp}.Abortos`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Partos"
                        label="Partos"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Partos`)"
                        :error-messages="form.errors.get(`${formProp}.Partos`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-select dense outlined
                        multiple
                        :items="partosDetallesOpciones"
                        v-model="form[formProp].PartosDetalle"
                        label="Partos (detalle)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.PartosDetalle`)"
                        :error-messages="form.errors.get(`${formProp}.PartosDetalle`)"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Vaginales"
                        label="Vaginales"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Vaginales`)"
                        :error-messages="form.errors.get(`${formProp}.Vaginales`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].Cesareas"
                        label="Cesareas"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Cesareas`)"
                        :error-messages="form.errors.get(`${formProp}.Cesareas`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NacidosMuertos"
                        label="Nacidos Muertos"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NacidosMuertos`)"
                        :error-messages="form.errors.get(`${formProp}.NacidosMuertos`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NacidosVivos"
                        label="Nacidos Vivos"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NacidosVivos`)"
                        :error-messages="form.errors.get(`${formProp}.NacidosVivos`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NacidosViven"
                        label="Nacidos (viven)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NacidosViven`)"
                        :error-messages="form.errors.get(`${formProp}.NacidosViven`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NacidosMuerto1"
                        label="Nacidos (muerto 1sem)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NacidosMuerto1`)"
                        :error-messages="form.errors.get(`${formProp}.NacidosMuerto1`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].NacidosMuerto2"
                        label="Nacidos (muerto despues)"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.NacidosMuerto2`)"
                        :error-messages="form.errors.get(`${formProp}.NacidosMuerto2`)"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="number"
                        v-model="form[formProp].RnMayorPeso"
                        label="RN de mayor peso"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.RnMayorPeso`)"
                        :error-messages="form.errors.get(`${formProp}.RnMayorPeso`)"
                        suffix="g"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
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
            title: 'Antecedentes Obstétricos',


            partosDetallesOpciones: [
                { value: '0o3', text: '0 ó +3' },
                { value: 'm2500', text: '< 2500 g' },
                { value: 'multiple', text: 'Multiple' },
                { value: 'm37', text: '< 37 sem.' },
            ]
        }
    }
}
</script>

<style>

</style>