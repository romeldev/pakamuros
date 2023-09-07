<template>
    <v-card elevation="0">
        <v-card-title>
            <v-chip small label outlined text>
                <v-icon left>mdi-printer-wireless</v-icon>
                Gestion de Impresoras
            </v-chip>
            <v-spacer></v-spacer>
            <v-btn color="primary" small outlined @click="openForm()">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        <v-card-text class="py-1">
            <CSlimDataTable :respHeaders="headers" :items="records" :perPage="15">
                <template slot="online_status" slot-scope="{ item }">
                    <v-chip :color="item.online ? 'success' : 'error'" label small>
                        {{ item.online_status }}
                    </v-chip>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
                                ACCIONES
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="openForm(item)">
                                <v-list-item-title class="warning--text">
                                    <v-icon left color="warning">
                                        mdi-file-document-outline
                                    </v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="deleteItem(item)">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">
                                        mdi-trash-can-outline
                                    </v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CSlimDataTable>
        </v-card-text>
        <PrinterForm ref="printerFormRef" :api="apiResource" @event:saved="getRecords()"></PrinterForm>
    </v-card>
</template>

<script>
import PrinterForm from "./Form.vue";
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        PrinterForm
    },
    data: () => ({
        donwload: false,
        apiResource: "/soporte/printers",
        headers: [],
        records: [],
    }),
    created() {
        this.headers = [
            { text: "Id", value: "IdImpresora" },
            { text: "Nombre", value: "Nombre" },
            { text: "Conexion", value: "Conexion" },
            { text: "Estado", value: "online_status" },
            { text: "", value: "actions", width: "8rem" },
        ];
        this.getRecords();
    },
    methods: {
        getRecords() {
            axios.get(this.apiResource + '/records').then((response) => {
                this.records = response.data;
            });
        },
        openForm(item) {
            console.log(item);
            this.$refs.printerFormRef.open(item);
        },
        deleteItem(item){
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "ELIMINAR IMPRESORA",
                message: "Estas seguro de realizar esta accion?",
                icon: "question",
                callback: () => {
                    this.saveDeleteItem(item);
                },
            });
        },
        saveDeleteItem(item) {
            axios.delete(this.apiResource + "/" + item.IdImpresora).then((response) => {
                this.getRecords();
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
