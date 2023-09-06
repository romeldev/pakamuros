<template>
    <v-row dense>
        <v-col md="12">
            <v-text-field label="APELLIDOS Y NOMBRES" v-model="form.fullName" dense hide-details="auto" outlined
                @keydown.enter="$refs.dataTable.getRecords()"></v-text-field>
        </v-col>
        <v-col md="4">
            <v-text-field label="# DOC." v-mask="'############'" v-model="form.documento" dense hide-details="auto" outlined
                @keydown.enter="$refs.dataTable.getRecords()"></v-text-field>
        </v-col>
        <v-col md="4">
            <v-text-field label="# HC" v-mask="'############'" v-model="form.hc" dense hide-details="auto" outlined
                @keydown.enter="$refs.dataTable.getRecords()"></v-text-field>
        </v-col>
        <v-col md="4">
            <v-text-field label="# ID" v-mask="'############'" v-model="form.idPaciente" dense hide-details="auto" outlined
                @keydown.enter="$refs.dataTable.getRecords()"></v-text-field>
        </v-col>
        <v-col md="12">
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :per_page="6">
                <template #actions="{ item }">
                    <v-btn @click="$emit('selected', item)" x-small icon outlined color="primary">
                        <v-icon>mdi-plus-circle-outline</v-icon>
                    </v-btn>
                </template>
            </CDataTable>
        </v-col>
    </v-row>
</template>

<script>
import { mapActions } from "vuex";
export default {
    components: {},
    props: {
        error: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        dialogWidth: { type: String, default: "80rem" },
        apiUrl: { type: String, default: "/common" },
    },
    data: () => ({
        loading: false,
        form: new Form({
            fullName: null,
            documento: null,
            hc: null,
            idPaciente: null,
            service: "getPacientesV2",
        }),
        headers: [
            {
                text: "Id",
                align: "start",
                sortable: false,
                value: "IdPaciente",
            },
            { text: "Apellidos y Nombres", value: "ApellidosNombres" },
            { text: "# DOC", value: "NroDocumento" },
            { text: "# HC", value: "NroHistoriaClinica" },
            { text: "", value: "actions", sortable: false, width: "2rem" },
        ],
    }),
    mounted() {

    },
    methods: {
    },
};
</script>
