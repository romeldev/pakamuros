<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="Buscador de HC"
                @click:search="$refs.dataTable.getRecords()" filter>
                <template #body.append>
                    <v-row>
                        <div class="col-md-6">
                            <SearchPacienteV2 @selected="handlePaciente($event)" @cleared="clearPaciente">
                            </SearchPacienteV2>
                        </div>
                    </v-row>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch>
                <template #actions="{ item }">
                    <CDataActions @click="$emit('click:crud', $event, item)"></CDataActions>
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
            default: "/archivoclinico/cita-asignada",
        },
    },
    data: () => ({
        headers: [
            { text: 'Usuario', value: 'empleado' },
            { text: 'Digitos Asignados', value: 'digitos_asignados' },
            { text: 'F.Creación', value: 'created_at', 'width': '15rem' },
            { text: 'F.Actualización', value: 'updated_at', 'width': '15rem' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "10rem" },
        ],
    }),
    methods: {
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
        clearPaciente() {
        },
        handlePaciente(paciente) {
        },
    },
};
</script>
