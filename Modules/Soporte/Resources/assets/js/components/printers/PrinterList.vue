<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable crud @click:create="$emit('click:crud')">
                <template #crud>
                    <v-col cols="auto">
                        <!-- <v-btn color="primary" small dark @click="$emit('click:crud')">
                            <v-icon left>mdi-plus</v-icon>
                            Nuevo
                        </v-btn> -->
                        <!-- <v-spacer></v-spacer> -->
                        <template v-if="$vuetify.breakpoint.xsOnly">
                                <v-btn color="primary" style="width: 24px; height: 24px;" dark fab @click="$emit('click:crud')">
                                    <v-icon small>mdi-plus</v-icon>
                                </v-btn>
                            </template>
                            <template v-else>
                                <v-btn color="primary" small @click="$emit('click:crud')">
                                    <v-icon left>mdi-plus</v-icon>
                                    Nuevo
                                </v-btn>
                            </template>
                        <v-tooltip bottom>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn color="warning" v-bind="attrs" v-on="on" x-small fab dark @click="$refs.printerFixForm.openForm()"
                                    :loading="form.busy">
                                    <v-icon small>mdi-printer-pos-wrench</v-icon>
                                </v-btn>
                            </template>
                            <span>RECONECTAR IMPRESORA</span>
                        </v-tooltip>
                        <PrinterFixForm ref="printerFixForm" @event:success="getData" />
                    </v-col>
                </template>
                <template #body.append>
                    <v-col cols="6" sm="4" md="4">
                        <v-text-field label="Nombre" v-model="form.nombre" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="4">
                        <v-text-field label="CONEXIÓN" v-model="form.conexion" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="4">
                        <v-text-field label="Shared" v-model="form.shared" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="3" md="3">
                        <v-text-field label="Driver" v-model="form.driver" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="5" sm="3" md="3">
                        <v-text-field label="Port" v-model="form.port" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="5" sm="3" md="2">
                        <VCheckbox3 v-model="form.status" valueTrue="1" valueFalse="0" label="DISPONIBLES"
                            @keydown.enter="getData()"></VCheckbox3>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch :filters="form"
                queryActions>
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
                    <CDataActionsDial hiddeWatch @click="triggerEvent($event, item)">
                        <template #body.prepend>                         <!-- hiddeWatch &&-->
                            <v-btn @click="test(item.IdImpresora)" :disabled="hiddeWatch && can('C')" fab x-small
                                color="primary" title="IMPRESIÓN DE PRUEBA">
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
import PrinterFixForm from "./PrinterFixForm.vue";
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        PrinterForm,
        PrinterFixForm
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
            { text: "N°", value: "index", align: 'center' },
            { text: "Id", value: "IdImpresora", align: 'center' },
            { text: "Nombre", value: "Nombre", sortable: true },
            { text: "Conexion", value: "Conexion", sortable: true },
            { text: "Shared", value: "shared", sortable: true, align: 'center' },
            { text: "Driver", value: "driver", sortable: true , align: 'center'},
            { text: "Port", value: "port", sortable: true, align: 'center' },
            { text: "Estado", value: "online_status", sortable: true, align: 'center' },
            { text: "Acciones", value: "actions", width: "4rem", align: 'center' },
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
