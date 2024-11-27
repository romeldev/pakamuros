<template>
    <v-card elevation="0">
        <!-- <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" clearable
                :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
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
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #actions="{ item }">
                    <v-btn @click="eliminar(item)" icon x-small color="error" title="ELIMINAR">
                        <v-icon>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data: () => ({
        title: "Transacciones DB'S",
        icon: "mdi-database-arrow-right",
        apiUrl: "/general/transaccion",
        form: new Form({}),
        headers: [
            // { text: "ID", sortable: false, value: "IdSession", width: "10rem", sortable: true},
            { text: "HostName", sortable: false, value: "HostName", width: "10rem", sortable: true },
            { text: "LoginName", sortable: false, value: "LoginName", width: "10rem", sortable: true },
            { text: "IdTransaction", sortable: false, value: "IdTransaction", width: "10rem", sortable: true },
            { text: "TransactionName", sortable: false, value: "TransactionName", sortable: true },
            { text: "TransactionBeginTime", sortable: false, value: "TransactionBeginTime", sortable: true },
            { text: "IdDataBase", sortable: false, value: "IdDataBase", sortable: true },
            { text: "DataBaseName", sortable: false, value: "DataBaseName", sortable: true },
            { text: "QueryText", sortable: false, value: "QueryText", sortable: true },
            { text: "Acciones", sortable: false, value: "actions", width: "2rem", },
        ]
    }),
    mounted() {
    },
    methods: {
        async getData(reset = true) {
            await this.$nextTick();
            await this.$refs.dataTable.getRecords(reset)
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        async eliminar(item) {
            try {
                if (!confirm("¿Está seguro de eliminar este registro?")) return;
                let { data } = await axios.delete(this.apiUrl + '/' + item.IdSession);
                await this.getData();
            } catch (error) {
                this.$toast2('error', error);
            }
        },
        triggerEvent(event, item) {
            if (event == 'delete') {
                this.eliminar(item);
            } else {
                this.$emit('click:crud', event, item);
            }
        },
    },

}
</script>

<style></style>
