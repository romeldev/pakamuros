<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC INFORMATIZADAS"
                @click:search="$refs.dataTable.getRecords()" filter>
                <template #body.append>
                    <v-col cols="12" md="2">
                        <input type="checkbox" id="sync_check" v-model="form.sync" />
                        <label for="sync_check"> <strong>SYNC</strong> </label>
                    </v-col>
                    <v-col cols="12" md="2">
                        <input type="checkbox" id="procesado_check" v-model="form.procesado" />
                        <label for="procesado_check"> <strong>PROCESADO</strong> </label>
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
                    <v-chip :color="item.procesado ? 'success' : 'error'" x-small>{{ item.procesado ? 'SI' : 'NO'
                    }}</v-chip>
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
            sync: false,
            procesado: false,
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
