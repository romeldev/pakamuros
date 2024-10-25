<template>
    <v-card>
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC S/N CUENTA"
                @click:search="$refs.dataTable.getRecords()" filter>
                <template #body.append>
                    <v-col md="4">
                        <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch>
                <template #actions="{ item }">
                    <!-- <CDataActions @click="$emit('click:crud', $event, item)"></CDataActions> -->
                    <v-btn fab x-small outlined color="success" title="Visualizar"
                        :to="{ name: `archivo.antiguas.id`, params: { id: item.name } }">
                        <v-icon x-small color="success"> mdi-eye </v-icon>
                    </v-btn>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/archivoclinico/repositorio/antiguas",
        },
    },
    data: () => ({
        showModal: true,
        form: new Form({
            hc: null,
        }),
        headers: [
            { text: 'Archivo', value: 'name' },
            { text: 'F. Actualización', value: 'date', 'width': '15rem', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "5rem", align: 'center' },
        ],
    }),
    methods: {
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
        clearPaciente() {
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
    },
};
</script>
