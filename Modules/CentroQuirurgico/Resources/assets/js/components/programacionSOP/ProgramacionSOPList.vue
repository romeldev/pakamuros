<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="PROGRMACION SOP" @click:create="$emit('click:crud')"
                @click:search="$refs.dataTable.getRecords()" :crud="can(permissions, 'Agregar')">
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable apiResource="/archivoclinico/archivero" ref="dataTable" :headers="headers" autoSearch>
                <template #actions="{ item }">
                    <CDataActions @click="$emit('click:crud', $event, item)" :permissions="permissions"></CDataActions>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        permissions: {
            type: String,
            default: "PCM",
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
    },
};
</script>
