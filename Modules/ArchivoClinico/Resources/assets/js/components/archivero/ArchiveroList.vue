<template>
    <v-card elevation="0">
        <!-- <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="ARCHIVERO" @click:create="$emit('click:crud')"
                @click:search="$refs.dataTable.getRecords()" crud>
            </CDataFilter>
        </v-card-subtitle> -->
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="triggerEvent('create', null)"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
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
        title: "ARCHIVERO",
        icon: "mdi-text-box-check",
        headers: [
            { text: 'Usuario', value: 'empleado' },
            { text: 'Dígitos Asignados', value: 'digitos_asignados', align: 'center' },
            { text: 'Fecha Creación', value: 'created_at', 'width': '15rem', align: 'center' },
            { text: 'Fecha Actualización', value: 'updated_at', 'width': '15rem', align: 'center' },
            { text: 'Acciones', value: 'actions', width: 100, sortable: false, align: 'center'},
        ],
    }),
    methods: {
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
        triggerEvent(event, item) {
            if (event == 'delete') {
                this.eliminar(item);
            } else {
                this.$emit('click:crud', event, item);
            }
        },
    },
};
</script>
