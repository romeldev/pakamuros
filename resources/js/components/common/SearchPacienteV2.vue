<template>
    <v-card elevation="0" :max-width="maxWidth" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card-title>
            <v-icon left>mdi-account-search-outline</v-icon>
            Buscar Paciente
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" tabindex="-1" @click="closeEvent()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-2" style="max-height: 62vh; overflow-y: auto;">
            <v-row  dense>

                <!-- <v-col cols="4" md="4">
                    <v-text-field label="ID" v-mask="'############'" v-model="form.idPaciente" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col> -->

                <v-col cols="6" sm="6" md="3">
                    <v-text-field label="N° Historia Clínica" v-mask="'############'" v-model="form.documento" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field label="N° Archivo" v-mask="'############'" v-model="form.hc" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="10" sm="10" md="4">
                    <v-text-field label="Apellidos y Nombres" v-model="form.fullName" dense hide-details="auto" outlined
                        @keydown.enter="$refs.dataTable.getRecords()" clearable></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn color="primary" @click="$refs.dataTable.getRecords()" :loading="loading" fab small class="ml-2">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="9"
                        @handleItem="selected($event)" @dblclick:row="selected($event)">
                        <template slot="ApellidosNombres" slot-scope="{ item }">
                            {{ item.ApellidosNombres | capitalize}}
                        </template>
                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" style="width: 20px; height: 20px;" fab dark color="primary">
                                <v-icon small>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </CDataTable>
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "70rem" },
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
                text: "ID",
                align: "center",
                sortable: false,
                value: "IdPaciente",
            },
            { text: "Apellidos y Nombres", value: "ApellidosNombres" },
            { text: "N° Historia Clínica", value: "NroDocumento", align:'center' },
            { text: "N° Archivo", value: "NroHistoriaClinica", align:'center' },
            { text: "Acciones", value: "actions", sortable: false, width: "2rem", align:'center' },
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
