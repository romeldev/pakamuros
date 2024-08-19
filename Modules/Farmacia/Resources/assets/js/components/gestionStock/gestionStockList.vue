<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <VueIcon :icon="icon" />
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row class="pa-3">
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense outlined clearable type="date" label="Desde" v-model="form.FechaInicio"
                        hide-details="auto" :error="form.errors.has('FechaInicio')"
                        :error-message="form.errors.get('FechaInicio')" @keyup.enter="getData()"></v-text-field>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import moment from "moment";
export default {
    data: () => ({
        icon: "img-gestion-stock",
        title: "GESTION DE STOCKS - DISPONIBILIDAD DE MEDICAMENTOS ESENCIALES",
        records: [],
        form: new Form({
            FechaInicio: moment().format("YYYY-MM-DD"),
        }),
        headers: [
            { text: "Codigo", value: "Codigo" },
            { text: "Descripción", value: "Descripcion" },
            { text: "F.F.", value: "FormaFarmaceutica" },
            { text: "E/S", value: "TipoMov" },
        ],
    }),

    methods:{
        getData(){
            console.log('getData');
        }
    }

}
</script>

<style></style>
