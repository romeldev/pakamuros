<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC INFORMATIZADAS"
                @click:search="$refs.dataTable.getRecords()" filter>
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
                <template #actions="{ item }">
                    <!-- <CDataActions @click="$emit('click:crud', $event, item)"></CDataActions> -->
                    <!-- <v-btn fab x-small outlined color="success" title="Visualizar"
                        :to="{ name: `archivo.informatizado.index`, params: { id: item.Cuenta } }">
                        <v-icon x-small color="success"> mdi-eye </v-icon>
                    </v-btn> -->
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
            { text: 'Tipo', value: 'id_tipo_comprobante' },
            { text: 'IdComprobante', value: 'idComprobantePago' },
            { text: 'Operacion', value: 'tipo_operacion' },
            { text: 'Sync', value: 'enviado' },
            { text: 'Procesado', value: 'procesado' },
            { text: 'Origen', value: 'origen' },
            { text: 'Respuesta', value: 'respuesta' },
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
