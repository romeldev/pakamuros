<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn @click="openForm" small icon class="ml-1" color="primary">
                <v-icon >mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table dense :headers="headers"
                        :items="records" :loading="loading_submit"
                        loading-text="Cargando..." disable-sort
                        class="elevation-1">
                        <template v-slot:item.actions="{ item }">
                            <v-icon small color="error" title="Eliminar" @click="deleteRecord(item)">mdi-delete</v-icon>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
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
        icon: 'mdi-key',
        title: 'TOKENS',
        loading: false,
        apiResource: "/supervisor/tokens",
        headers: [],
        records: [],
    }),
    created() {
        this.headers = [
            { text: "ID", value: "id", align: 'center' },
            { text: "Nombre", value: "name", align: 'center' },
            { text: "Habilidades", value: "abilities", align: 'center' },
            { text: "Ultimo Uso", value: "last_used_at", align: 'center' },
            { text: "Creado", value: "created_at", align: 'center' },
            { text: "Actualizado", value: "updated_at", align: 'center' },
            { text: "Usuario", value: "user", align: 'center' },
            { text: "Acciones", value: "actions", align: 'center' },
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
