<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC INFORMATIZADAS"
                @click:search="$refs.dataTable.getRecords()">
                <template #body.append>
                    <v-col md="2">
                        <SearchPacienteMenu @selected="handlePaciente($event)" ref="pacienteMenu">
                            <template v-slot:activator>
                                <v-text-field label="# HC" v-model="form.hc" hide-details dense outlined clearable
                                    append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                                    @click:append="$refs.pacienteMenu.openEvent()" @click:clear="clearPaciente"
                                    @keydown.enter="getData()"></v-text-field>
                            </template>
                        </SearchPacienteMenu>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="CUENTA" v-model="form.idCuenta" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.medicoId" label="MEDICO" outlined :items="medicos"
                            item-value="IdMedico" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.especialidadId" label="ESPECIALIDAD" outlined
                            :items="especialidades" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.servicioId" label="SERVICIO" outlined
                            :items="servicios" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch :filters="form">
                <template #enviado="{ item }">
                    <v-chip :color="item.enviado ? 'success' : 'error'" x-small>{{ item.enviado ? 'SI' : 'NO' }}</v-chip>
                </template>
                <template #procesado="{ item }">
                    <v-chip :color="item.procesado ? 'success' : 'error'" x-small>{{ item.procesado ? 'SI' : 'NO' }}</v-chip>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/caja/fact-control",
        },
    },
    data: () => ({
        showModal: true,
        form: new Form({
            hc: null,
            idCuenta: null,
            medicoId: null,
            especialidadId: null,
            servicioId: null,
        }),
        headers: [
            { text: '#', value: 'id' },
            { text: 'Tipo', value: 'tipoComprobante' },
            { text: 'Documento', value: 'documento' },
            { text: 'Operacion', value: 'tipoOperacionText' },
            { text: 'Sync', value: 'enviado' },
            { text: 'Procesado', value: 'procesado' },
            { text: 'Origen', value: 'origen' },
            // { text: 'Respuesta', value: 'respuesta' },
            { text: 'Fecha', value: 'fecha' },
            { text: '', value: 'actions', sortable: false, "width": "5rem" },
        ],
    }),
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            especialidades: state => state.repo.maestras.especialidades,
            servicios: state => state.repo.maestras.servicios,
        }),
    },
    methods: {
        clearPaciente() {
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        getData() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>
