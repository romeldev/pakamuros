<template>
    <v-card elevation="0" :max-width="dialogWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="11">
                    <v-text-field label="APELLIDOS Y NOMBRES" v-model="form.fullName" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="1">
                    <v-fab-transition>
                        <v-btn color="error" fab small dark bottom right absolute tabindex="-1"
                            style="margin-bottom: 30px; margin-right: -20px" @click="closeEvent()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-fab-transition>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="# DOC." v-mask="'############'" v-model="form.documento" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="# HC" v-mask="'############'" v-model="form.hc" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="# ID" v-mask="'############'" v-model="form.idPaciente" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :per_page="6">
                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" x-small icon outlined color="primary">
                                <v-icon>mdi-plus-circle-outline</v-icon>
                            </v-btn>
                        </template>
                    </CDataTable>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions } from "vuex";
export default {
    components: {},
    props: {
        dialogWidth: { type: String, default: "40rem" },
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
        closeEvent() {
            this.clear();
            this.$emit("click:close");
        },
        clear() {
            this.form.reset();
            this.form.clear();
            this.$refs.dataTable.clear();
        },
        selected(data) {
            this.$emit("selected", data);
            this.clear();
        },
    },
};
</script>
