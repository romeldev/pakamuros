<template>
    <v-card elevation="0" :max-width="dialogWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="11">
                    <PacienteField v-model="form.hc" @keydown:enter="$refs.dataTable.getRecords()"
                        @change="$refs.dataTable.getRecords()">
                    </PacienteField>
                    <!-- <v-text-field label="# DOC." v-mask="'############'" v-model="form.documento" dense hide-details="auto"
                        outlined @keydown.enter="$refs.dataTable.getRecords()" clearable>
                    </v-text-field> -->
                </v-col>
                <v-col cols="1">
                    <v-fab-transition>
                        <v-btn color="error" fab small dark bottom right absolute tabindex="-1"
                            style="margin-bottom: 30px; margin-right: -20px" @click="closeEvent()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-fab-transition>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="4"
                        @click:row="selected($event)">
                        <template #FechaHoraIngreso="{ item }">
                            {{ $moment(item.FechaHoraIngreso).format('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template #Paciente="{ item }">
                            {{ item.Paciente?.ApellidosNombres }}
                        </template>
                        <template #NroHistoriaClinica="{ item }">
                            {{ item.Paciente?.NroHistoriaClinica }}
                        </template>
                        <template #NroDocumento="{ item }">
                            {{ item.Paciente?.NroDocumento }}
                        </template>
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
export default {
    components: {},
    props: {
        dialogWidth: { type: String, default: "40rem" },
        apiUrl: { type: String, default: "/common" },
        returnObject: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        form: new Form({
            hc: null,
            service: "getAtencionesV2",
        }),
        headers: [
            {
                text: "#Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            { text: "F.Ingreso", value: "FechaHoraIngreso" },
            { text: "F.F", value: "FuenteFinanciamiento" },
            { text: "Estado", value: "EstadoCuenta" },
            { text: "Servicio", value: "ServicioIngreso" },
            { text: "Medico", value: "MedicoIngreso" },
            { text: "Paciente", value: "Paciente" },
            { text: "#HC", value: "NroHistoriaClinica" },
            { text: "#DOC", value: "NroDocumento" },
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
                this.$emit("selected", data.IdCuentaAtencion);
            }
            this.clear();
        },
    },
};
</script>
