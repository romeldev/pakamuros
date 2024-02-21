<template>
    <v-card elevation="0" :max-width="maxWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="6" md="3">
                    <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()">
                    </PacienteField>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="N° Historia Clínica" v-mask="'############'" hide-details="auto" dense outlined v-model="form.doc"
                        @keydown.enter="getRecords()" @change="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="N° Cuenta" v-mask="'############'" hide-details="auto" dense outlined
                        v-model="form.IdCuentaAtencion" @keydown.enter="getRecords()" @change="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="medicos" label="Médico" hide-details="auto" dense outlined
                        v-model="form.medicoId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="servicios" label="Servicio" hide-details="auto" dense outlined
                        v-model="form.servicioId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="4"
                        @dblclick:row="selected($event)">
                        <template #FechaHoraIngreso="{ item }">
                            {{ $moment(item.FechaHoraIngreso).format('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template #EstadoCuenta="{ item }">
                            <v-chip :color="item.EstadoCuentaColor" label outlined small>{{ item.EstadoCuenta }}</v-chip>
                        </template>

                        <template #Paciente="{ item }">
                            {{ item.Paciente?.ApellidosNombres | capitalize }}
                        </template>

                        <template slot="ServicioIngreso" slot-scope="{ item }">
                            {{ item.ServicioIngreso | capitalize}}
                        </template>

                        <template slot="MedicoIngreso" slot-scope="{ item }">
                            {{ item.MedicoIngreso | capitalize}}
                        </template>

                        <template #NroHistoriaClinica="{ item }">
                            {{ item.Paciente?.NroHistoriaClinica }}
                        </template>

                        <template #NroDocumento="{ item }">
                            {{ item.Paciente?.NroDocumento }}
                        </template>
                        
                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" x-small icon outlined color="primary"
                                :disabled="disableSelectFunction ? disableSelectFunction(item) : false">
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
import { mapState } from 'vuex';
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "100%" },
        apiUrl: { type: String, default: "/common" },
        disableSelectFunction: { default: null },
        returnObject: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        form: new Form({
            hc: null,
            doc: null,
            service: "getAtencionesV2",
            hideFutures: true,
            medicoId: null,
            servicioId: null,
            IdCuentaAtencion: null,
        }),
        headers: [
            {
                text: "N° Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            { text: "Fecha Ingreso", value: "FechaHoraIngreso" },
            { text: "Tipo Financiamiento", value: "FuenteFinanciamiento" },
            { text: "Estado", value: "EstadoCuenta" },
            { text: "Servicio", value: "ServicioIngreso" },
            { text: "Médico", value: "MedicoIngreso" },
            { text: "Paciente", value: "Paciente" },
            { text: "N° Archivo", value: "NroHistoriaClinica" },
            { text: "N° Historia Clínica", value: "NroDocumento" },
            { text: "", value: "actions", sortable: false, width: "2rem" },
        ],
    }),
    computed: {
        ...mapState({
            "medicos": state => state.repo.maestras.medicos,
            "servicios": state => state.repo.maestras.servicios,
        })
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
            if (this.disableSelectFunction && this.disableSelectFunction(data)) return;
            if (this.returnObject) {
                this.$emit("selected", data);
            } else {
                this.$emit("selected", data.IdCuentaAtencion);
            }
            this.clear();
        },
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>
