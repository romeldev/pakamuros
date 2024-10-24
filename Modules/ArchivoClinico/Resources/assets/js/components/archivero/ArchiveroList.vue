<template>
    <v-card class="py-3">
        <v-card-subtitle class="pa-0">
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="Asignación de HC" @click:create="$emit('click:crud')"
                @click:search="$refs.dataTable.getRecords()" crud>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <CDataTable apiResource="/archivoclinico/archivero" ref="dataTable" :headers="headers" autoSearch>
                <template slot="empleado" slot-scope="{ item }">
                    {{ item.empleado | capitalize}}
                </template>

                <template slot="created_at" slot-scope="{ item }">
                    {{ $moment(item.created_at).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template slot="updated_at" slot-scope="{ item }">
                    {{ $moment(item.updated_at).format('DD/MM/YYYY HH:mm') }}
                </template>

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
        permissions: {
            type: String,
            default: "wh.tags",
        },
    },
    data: () => ({
        headers: [
            { text: 'Usuario', value: 'empleado' },
            { text: 'Dígitos Asignados', align: 'center', value: 'digitos_asignados' },
            { text: 'Fecha Creación', align: 'center', value: 'created_at', 'width': '15rem' },
            { text: 'Fecha Actualización', align: 'center', value: 'updated_at', 'width': '15rem' },
            { text: 'Acciones', value: 'actions', align: 'center', sortable: false, "width":"10rem" },
        ],
    }),
    methods: {
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>
