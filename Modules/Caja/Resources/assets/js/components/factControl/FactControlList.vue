<template>
    <v-card class="py-1">
        <v-card-subtitle class="pa-3">

            <CDataFilter class="pa-2" elevation="0" iconTag="mdi-note-check" textTag="CONTROL DE FACTURACIÓN"
                @click:search="$refs.dataTable.getRecords()" filter crud>
                <template #body.append>
                    <v-col cols="4" sm="4" md="2">
                        <VCheckbox3 v-model="form.sync" valueTrue="1" valueFalse="0" label="SYNC"
                            @keydown.enter="$refs.dataTable.getRecords()"></VCheckbox3>
                    </v-col>
                    <v-col cols="4" sm="4" md="2">
                        <VCheckbox3 v-model="form.procesado" valueTrue="1" valueFalse="0" label="PROCESADO"
                            @keydown.enter="$refs.dataTable.getRecords()"></VCheckbox3>
                    </v-col>
                    <v-col cols="3" sm="2" md="2" class="text-left">
                        <v-btn fab small class="primary" @click="$refs.dataTable.getRecords()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
                <v-spacer></v-spacer>

                <template #crud>
                        <v-btn color="success" small @click="regenerate()" :loading="form.busy">
                            <VueIcon icon="mdi-compost" left></VueIcon>
                            REGENERAR
                        </v-btn>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch :filters="form" showExpand
                singleExpand>
                <template #enviado="{ item }">
                    <v-chip :color="item.enviado ? 'success' : 'error'" x-small>{{ item.enviado ? 'SI' : 'NO'
                        }}</v-chip>
                </template>
                <template #procesado="{ item }">
                    <v-chip :color="item.procesado ? 'success' : 'error'" x-small>{{ item.procesado ? 'SI' : 'NO'
                        }}</v-chip>
                </template>
                <template #expandedItem="{ item, headers }">
                    <td :colspan="headers.length" class="px-0">
                        {{item.respuesta}}
                    </td>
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
            sync: 0,
            procesado: 0,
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
        regenerate() {
            this.form.post(this.apiUrl).then(() => {
                this.$refs.dataTable.getRecords();
            });
        }
    },
};
</script>
