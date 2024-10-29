<template>
    <v-card>
        <v-card-subtitle class="pa-3">
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable crud @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="6" md="4">
                        <VCheckbox3 v-model="form.status" valueTrue="1" valueFalse="0" label="DISPONIBLES"
                            @keydown.enter="getData()"></VCheckbox3>
                    </v-col>
                    <v-col cols="6" md="4">
                        <v-text-field label="Nombre" v-model="form.nombre" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" md="4">
                        <v-text-field label="CONEXIÓN" v-model="form.conexion" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" md="4">
                        <v-text-field label="Shared" v-model="form.shared" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" md="4">
                        <v-text-field label="Driver" v-model="form.driver" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" md="4">
                        <v-text-field label="Port" v-model="form.port" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch :filters="form" queryActions>
                <template #index="{ index }">
                    {{ index + 1 }}
                </template>
                <template #online_status="{ item }">
                    <v-chip :color="item.online ? 'success' : 'error'" label small>
                        {{ item.online_status }}
                    </v-chip>
                </template>
                <template #actions="{ item }">
                                 <!-- hiddeWatch -->
                    <CDataActionsDial            @click="triggerEvent($event, item)">
                        <template #body.prepend>                         <!-- hiddeWatch &&-->
                            <v-btn @click="test(item.IdImpresora)" :disabled="             can('C')" fab x-small color="primary"
                                title="IMPRESIÓN DE PRUEBA">
                                <v-icon>mdi-printer-pos-play-outline</v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import PrinterForm from "./PrinterForm.vue";
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        PrinterForm
    },
    data: () => ({
        title: "IMPRESORAS",
        icon: "mdi-printer",
        donwload: false,
        apiResource: "/soporte/printers",
        headers: [],
        form: new Form({
            status: null,
            nombre: null,
            conexion: null,
            driver: null,
            port: null,
            shared: null,
        })
    }),
    created() {
        this.headers = [
            { text: "N°", value: "index" },
            { text: "ID", value: "IdImpresora" },
            { text: "Nombre", value: "Nombre", sortable: true },
            { text: "Conexion", value: "Conexion", sortable: true },
            { text: "Shared", value: "shared", sortable: true },
            { text: "Driver", value: "driver", sortable: true },
            { text: "Port", value: "port", sortable: true },
            { text: "Estado", value: "online_status", sortable: true },
            { text: "Acciones", value: "actions", width: "4rem" },
        ];
    },
    methods: {
        getData() {
            this.$refs.dataTable.getRecords();
        },
        async deleteItem(item) {
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "ELIMINAR IMPRESORA",
                message: "Estas seguro de realizar esta accion?",
                icon: "question",
                callback: () => {
                    this.saveDeleteItem(item);
                },
            });
        },
        async saveDeleteItem(item) {
            try {
                await axios.delete(this.apiResource + "/" + item.IdImpresora);
                this.getData();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        triggerEvent(event, item) {
            if (event == 'delete') {
                this.deleteItem(item);
            } else {
                this.$emit('click:crud', event, item);
            }
        },
        async test(id) {
            try {
                await axios.get(this.apiResource + "/test/" + id);
                this.$toast2("success", "Impresión de prueba realizada con exito");
            } catch (error) {
                this.$toast2("error", error);
            }
        }
    },
};
</script>

<style>
.scroller {
    max-height: 500px;
    overflow-y: auto;
}
</style>
