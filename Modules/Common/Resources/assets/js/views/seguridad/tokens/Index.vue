<template>
    <v-card elevation="0">
        <v-card-title>
            <v-spacer></v-spacer>
            <v-btn @click="openForm" small color="primary" outlined>
                <v-icon left>mdi-plus</v-icon>
                CREAR</v-btn>
        </v-card-title>
        <v-card-text class="py-1">
            <v-data-table dense :headers="headers" :items="records" :loading="loading_submit" loading-text="Cargando..."
                class="elevation-1">
                <template v-slot:item.actions="{ item }">
                    <v-icon small color="error" title="" @click="deleteRecord(item)">mdi-delete</v-icon>
                </template>
            </v-data-table>
        </v-card-text>
        <Form ref="refForm" @refresh="getRecords"></Form>
    </v-card>
</template>
<script>
import Form from "./Form.vue";
export default {
    components: {
        Form,
    },
    data: () => ({
        loading_submit: false,
        apiResource: "/supervisor/tokens",
        headers: [],
        records: [],
    }),
    created() {
        this.headers = [
            { text: "N°", value: "id" },
            { text: "Nombre", value: "name" },
            { text: "Habilidades", value: "abilities" },
            { text: "Ultimo_Uso", value: "last_used_at" },
            { text: "Creado", value: "created_at" },
            { text: "Actualizado", value: "updated_at" },
            { text: "Usuario", value: "user" },
            { text: "", value: "actions" },
        ];
        this.getRecords();
    },
    methods: {
        getRecords() {
            this.loading_submit = true;
            axios
                .get(this.apiResource)
                .then(({ data }) => {
                    this.records = data;
                })
                .catch((error) => {
                    this.$store.dispatch("showError", error);
                })
                .finally(() => {
                    this.loading_submit = false;
                });
        },
        openForm() {
            this.$refs.refForm.openForm();
        },
        deleteRecord(record) {
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "Eliminar",
                message: "¿Está seguro de eliminar este registro?",
                callback: () => {
                    this.loading_submit = true;
                    axios
                        .delete(`${this.apiResource}/${record.id}`)
                        .then(({ data }) => {
                            this.$store.dispatch("SHOW_SUCCESS", data);
                            this.getRecords();
                        })
                        .catch((error) => {
                            this.$store.dispatch("SHOW_ERROR", error);
                        })
                        .finally(() => {
                            this.loading_submit = false;
                        });
                },
            });
        },
    },
};
</script>

<style>
.scroller {
    max-height: 500px;
    overflow-y: auto;
}
</style>
