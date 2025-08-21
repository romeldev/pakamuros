<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="$refs.dataTable.getRecords()" filter crud>
                <template #body.append>
                    <v-col cols="auto">
                        <VCheckbox3 v-model="form.sync" valueTrue="1" valueFalse="0" label="SYNC"
                            @keydown.enter="$refs.dataTable.getRecords()"></VCheckbox3>
                    </v-col>
                    <v-col class="ml-8 mr-8" cols="auto">
                        <VCheckbox3 v-model="form.procesado" valueTrue="1" valueFalse="0" label="PROCESADO"
                            @keydown.enter="$refs.dataTable.getRecords()"></VCheckbox3>
                    </v-col>
                    <!-- <v-spacer></v-spacer> -->
                </template>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="success" small outlined @click="regenerate()" :loading="form.busy">
                            <VueIcon icon="gif-bug" left></VueIcon>
                            REGENERAR
                        </v-btn>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch :filters="form" showExpand
                singleExpand>
                <template #expandedItem="{ item, headers }">
                    <td :colspan="headers.length" class="px-0">
                        <div class="text-wrap scrollable-content">
                            {{ item.respuesta }}
                        </div>
                    </td>
                </template>
                <template #enviado="{ item }">
                    <v-chip :color="item.enviado ? 'success' : 'error'" x-small>
                        {{ item.enviado ? 'SI' : 'NO' }}</v-chip>
                </template>
                <template #procesado="{ item }">
                    <v-chip :color="item.procesado ? 'success' : 'error'" x-small>
                        {{ item.procesado ? 'SI' : 'NO' }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <v-tooltip bottom>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn @click="send(item)" small :loading="form.busy" icon color="success" v-bind="attrs" v-on="on"
                                :disabled="item.procesado">
                                <v-icon small>mdi-send</v-icon>
                            </v-btn>
                        </template>
                        <span>ENVIAR A CDC</span>
                    </v-tooltip>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    data: () => ({
        icon: "gif-recibo",
        title: "CONTROL DE FACTURACIÓN",
        apiUrl: "/caja/fact-control",
        showModal: true,
        form: new Form({
            sync: 0,
            procesado: 0,
        }),
        headers: [
            { text: 'N° Comprobante', value: 'id', align: 'center' },
            { text: 'Tipo', value: 'tipoComprobante', align: 'center' },
            { text: 'Documento', value: 'documento', align: 'center' },
            { text: 'Operacion', value: 'tipoOperacionText', align: 'center' },
            { text: 'Sync', value: 'enviado', align: 'center' },
            { text: 'Procesado', value: 'procesado', align: 'center' },
            { text: 'Origen', value: 'origen', align: 'center' },
            // { text: 'Respuesta', value: 'respuesta' },
            { text: 'Fecha', value: 'fecha', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "5rem", align: 'center' },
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
        },
        async send(item) {
            try {
                this.form.busy = true;
                let { data } = await axios.put(`${this.apiUrl}/${item.id}`);
                this.getData();
                this.$toast2("success", data.message);
            } catch (error) {
                this.$toast2("error", error)
            } finally {
                this.form.busy = false;
            }
        }
    },
};
</script>
<style scoped>
.scrollable-content {
    width: 100vw;
    max-height: 25vw;       /* Altura máxima */
    overflow-y: auto;       /* Scroll vertical */
    word-wrap: break-word;  /* Asegura que el texto no desborde horizontalmente */
    /* padding: 8px;           Espacio interno opcional */
}
</style>