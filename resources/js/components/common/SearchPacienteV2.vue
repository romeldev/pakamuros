<template>
    <v-card elevation="0" :max-width="maxWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-text-field label="Apellidos y Nombres" v-model="form.fullName" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="N° Historia Clínica" v-mask="'############'" v-model="form.documento" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="N° Archivo" v-mask="'############'" v-model="form.hc" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="ID" v-mask="'############'" v-model="form.idPaciente" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="6"
                        @handleItem="selected($event)" @dblclick:row="selected($event)">
                        <template slot="ApellidosNombres" slot-scope="{ item }">
                            {{ item.ApellidosNombres | capitalize}}
                        </template>
                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" x-small icon outlined color="primary">
                                <v-icon>mdi-plus-circle-outline</v-icon>
                            </v-btn>
                        </template>
                    </CDataTable>
                </v-col>
            </v-row>
            <v-fab-transition>
                <v-btn color="error" fab small dark top right absolute tabindex="-1"
                    style="margin-top: 20px; margin-right: -10px" @click="closeEvent()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "100%" },
        apiUrl: { type: String, default: "/common" },
        returnObject: { type: Boolean, default: false },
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
            { text: "N° Historia Clínica", value: "NroDocumento" },
            { text: "N° Archivo", value: "NroHistoriaClinica" },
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
            if (this.returnObject) {
                this.$emit("selected", data);
            } else {
                this.$emit("selected", data.NroHistoriaClinica);
            }
            this.clear();
        },
    },
};
</script>
