<template>
    <v-dialog v-model="showModal" persistent max-width="80rem">
        <v-card>
            <v-card-title>
                <h6>BUSCAR PECOSA</h6>
            </v-card-title>
            <v-card-text class="pb-0">
                <div class="row">
                    <div class="col-12 col-md-6 py-1 px-1">
                        <v-menu ref="menu" :close-on-content-click="false" v-model="menu" :nudge-right="40"
                            transition="scale-transition" offset-y min-width="290px">
                            <template v-slot:activator="{ on, attrs }">
                                <v-text-field v-model="searchValues.ano_ejec" label="AÑO EJECUCIÓN" outlined dense
                                    append-icon="mdi-calendar" v-bind="attrs" v-on="on"></v-text-field>
                            </template>
                            <v-date-picker ref="picker" v-model="date" @input="save" reactive no-title
                                :max="new Date().toISOString().substr(0, 4)"></v-date-picker>
                        </v-menu>
                    </div>
                    <div class="col-12 col-md-6 py-1 px-1">
                        <v-text-field v-model="searchValues.pecosa" label="PECOSA" dense outlined></v-text-field>
                    </div>
                    <div class="col-12 py-1 px-1 text-center">
                        <v-btn color="primary" @click="getRecords()">BUSCAR</v-btn>
                    </div>
                </div>
                <v-row>
                    <v-col cols="12">
                        <v-data-table :headers="headers" :items="records" :loading="loading_submit"
                            loading-text="Consultando items..." class="elevation-1" disable-pagination
                            :hide-default-footer="true">
                            <template v-slot:item.centro_costo_solicita="{ item }">
                                <div>
                                    {{ item.centro_costo_solicita.nombre }}
                                </div>
                            </template>
                            <template v-slot:item.centro_costo_solicitado="{ item }">
                                <div>
                                    {{ item.centro_costo_solicitado.nombre }}
                                </div>
                            </template>
                            <template v-slot:item.estado_solicitud="{ item }">
                                <v-chip small outlined :color="item.estado_solicitud.color">
                                    <v-avatar left>
                                        <v-icon>{{ item.estado_solicitud.icon }}</v-icon>
                                    </v-avatar>
                                    {{ item.estado_solicitud.nombre }}
                                </v-chip>
                            </template>
                            <template v-slot:item.actions="{ item }">
                                <v-btn color="primary" fab x-small dark @click="addItem(item)">
                                    <v-icon>mdi-plus</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <div style="width='20rem;'">
                            <v-pagination :disabled="loading_submit" @current-change="getRecords"
                                @input="handlePageChange" v-model="pagination.current_page"
                                :length="pagination.last_page" total-visible="7"></v-pagination>
                        </div>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" @click="close()" :loading="loading_submit">
                    Cerrar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        showModal: { type: Boolean, default: false },
        return: { type: Object },
        url: { type: String, default: "/almacen/pecosa" },
    },
    data: () => ({
        page: 1,
        date: null,
        menu: false,
        totalPages: 0,
        loading_submit: false,
        entriesInv: new Array(),
        searchValues: new Form({
            pecosa: null,
            ano_ejec: new Date().toISOString().substr(0, 4),
        }),
        pagination: { per_page: 6 },
        pageSize: 6,
        pageSizes: [3, 6, 9],
        records: new Array(),
        headers: new Array(),
        footerProps: new Array(),
        reglaNull: new Array(),
        errors: new Array(),
    }),
    computed: {},
    watch: {
        showModal(val) {
            if (val == true) {
                this.searchValues.reset();
                //this.getRecords();
            }
        },
        menu(val) {
            val && this.$nextTick(() => (this.$refs.picker.activePicker = "YEAR"));
        },
    },
    mounted() {
        // Tabla
        this.headers = [
            { text: "N°", value: "id", sortable: "false" },
            {
                text: "Solicitante",
                value: "centro_costo_solicita",
                sortable: "false",
            },
            {
                text: "Solicitado",
                value: "centro_costo_solicitado",
                sortable: "false",
            },
            { text: "T. Solicitud", value: "tipo_solicitud_text" },
            { text: "F. Registro", value: "fecha_creacion_text" },
            { text: "F. Respuesta", value: "fecha_respuesta_text" },
            { text: "Estado", value: "estado_solicitud" },
            { text: "", value: "actions", sortable: false },
        ];

        this.footerProps = {
            "disable-items-per-page": true,
        };
    },
    methods: {
        save(date) {
            this.$refs.menu.save(date);
            this.$refs.picker.activePicker = "YEAR";
            this.searchValues.ano_ejec = (date).substr(0, 4)
            this.menu = false;
        },
        async getResources() {
            await axios.get(`/${this.url}/search`).then(({ data }) => {
                this.entriesInv = data.inventario_origen;
            });
        },
        initialForm() {
            this.page = 1;
            this.totalPages = 0;
            this.items = [];
        },
        handlePageChange(value) {
            this.page = value;
            this.getRecords();
        },
        handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            this.getRecords();
        },
        async getRecords() {
            this.loading_submit = true;
            await axios
                .get(`/${this.url}/search?${this.getQueryParameters()}`)
                .then(({ data }) => {
                    this.records = data.data;
                    this.pagination = data;
                    this.pagination.per_page = parseInt(data.per_page);
                });
            this.loading_submit = false;
        },
        getQueryParameters() {
            return QueryString.stringify({
                page: this.pagination.current_page,
                per_page: this.pagination.per_page,
                ...this.searchValues,
            });
        },
        addItem(item) {
            let target = Object.assign({}, this.return);
            target.inner_assign(item);
            target.cantidad = 1;
            if ("show_btns_in_select" in target) {
                target.show_btns = target.show_btns_in_select;
                delete target.show_btns_in_select;
            }
            if (this.return.constructor.name === "Form") {
                this.$emit("update:return", new Form(target));
            } else {
                this.$emit("update:return", target);
            }
            this.close();
        },
        close() {
            this.$emit("update:showModal", false);
            this.initialForm();
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style></style>
