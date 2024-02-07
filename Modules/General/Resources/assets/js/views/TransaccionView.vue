<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" clearable
                :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch saveQuery loadQuery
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
        icon: "img-comando",
        apiUrl: "/general/transaccion",
        form: new Form({}),
        headers: [
            { text: "Id", sortable: false, value: "IdSession", width: "10rem" },
            { text: "HostName", sortable: false, value: "HostName", width: "10rem" },
            { text: "LoginName", sortable: false, value: "LoginName", width: "10rem" },
            { text: "IdTransaction", sortable: false, value: "IdTransaction", width: "10rem" },
            { text: "TransactionName", sortable: false, value: "TransactionName", },
            { text: "TransactionBeginTime", sortable: false, value: "TransactionBeginTime", },
            { text: "IdDataBase", sortable: false, value: "IdDataBase", },
            { text: "DataBaseName", sortable: false, value: "DataBaseName", },
            { text: "QueryText", sortable: false, value: "QueryText", },
            { text: "", sortable: false, value: "actions", width: "2rem", },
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
    },

}
</script>

<style></style>
