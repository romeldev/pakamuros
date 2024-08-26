<template>
    <v-dialog v-model="showModal" persistent max-width="900px">
        <template v-slot:activator="{ on, attrs }">
            <v-btn block v-bind="attrs" v-on="on" color="primary">BUSCAR BIEN</v-btn>
        </template>
        <v-card>
            <v-card-title>
                <h6>BUSCAR BIEN EN CATALOGO SIGA</h6>
            </v-card-title>
            <v-card-text class="pb-0">
                <v-row>
                    <v-col cols="12" class="py-1 px-1">
                        <v-autocomplete outlined dense hide-details clearable label="GRUPO BIEN" @change="getClases()"
                            v-on:keyup.enter="getRecords(true)" v-model="searchValues.GRUPO_BIEN"
                            :items="entriesGrupos">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" class="py-1 px-1">
                        <v-autocomplete outlined dense hide-details clearable @change="getFamilias()" label="CLASE BIEN"
                            v-on:keyup.enter="getRecords(true)" v-model="searchValues.CLASE_BIEN"
                            :items="entriesClases">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" class="py-1 px-1">
                        <v-autocomplete outlined dense hide-details clearable label="FAMILIA BIEN"
                            v-on:keyup.enter="getRecords(true)" v-model="searchValues.FAMILIA_BIEN"
                            :items="entriesFamilias">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" class="py-1 px-1">
                        <v-text-field outlined dense hide-details clearable label="CÓDIGO DEL BIEN"
                            v-on:keyup.enter="getRecords(true)" v-model="searchValues.CODIGO_ITEM">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" class="py-1 px-1">
                        <v-text-field outlined dense hide-details clearable label="NOMBRE DEL BIEN"
                            v-on:keyup.enter="getRecords(true)" v-model="searchValues.NOMBRE_ITEM">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" class="py-1 px-1 text-center">
                        <v-btn color="primary" @click="getRecords(true)">BUSCAR</v-btn>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <v-data-table :headers="headers" :items="records" :loading="loading_submit"
                            loading-text="Consultando items..." class="elevation-1" disable-pagination
                            :hide-default-footer="true">
                            <template v-slot:item.codigo="{ item }">
                                {{
        `${item.GRUPO_BIEN}.${item.CLASE_BIEN}.${item.FAMILIA_BIEN}.${item.ITEM_BIEN}`
    }}
                            </template>
                            <template v-slot:item.unidad_medida="{ item }">
                                {{
        `${item.unidad_medida != null
            ? item.unidad_medida.ABREVIATURA
            : ""
        }`
    }}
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
                <v-btn color="error" @click="close()"> Cerrar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        showModal: false,
        page: 1,
        totalPages: 0,
        loading_submit: false,
        searchValues: {
            TIPO_BIEN: "B",
            GRUPO_BIEN: null,
            CLASE_BIEN: null,
            FAMILIA_BIEN: null,
            NOMBRE_ITEM: null,
            CODIGO_ITEM: null,
        },
        pagination: { per_page: 6 },
        pageSize: 6,
        pageSizes: [3, 6, 9],
        records: [],
        entriesGrupos: [],
        entriesClases: [],
        entriesFamilias: [],
        entriesItems: [],
        headers: [],
        footerProps: [],
        reglaNull: [],
        errors: [],
    }),
    watch: {
        showModal(val) {
            if (val == true) {
                this.paramBusPac = "";
                this.tipBusSelecItem = { id: "ApeNom", nombre: "Apellidos y Nombres" };
            }
        },
        "searchValues.GRUPO_BIEN": {
            handler: function (val, oldVal) {
                Object.assign(this.searchValues, { CLASE_BIEN: null });
            },
        },
        "searchValues.CLASE_BIEN": {
            handler: function (val, oldVal) {
                Object.assign(this.searchValues, { FAMILIA_BIEN: null });
            },
        },
        "searchValues.FAMILIA_BIEN": {
            handler: function (val, oldVal) {
                Object.assign(this.searchValues, { ITEM_BIEN: null });
            },
        },
    },
    mounted() {
        // Tabla
        this.headers = [
            { text: "CODIGO", value: "codigo", sortable: "false" },
            { text: "NOMBRE ITEM", value: "NOMBRE_ITEM", sortable: "false" },
            { text: "UNI. MEDID.", value: "unidad_medida" },
            { text: "", value: "actions", sortable: false },
        ];

        this.footerProps = {
            "disable-items-per-page": true,
        };
        this.getGrupos();
    },
    methods: {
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
        async getGrupos() {
            await axios.get(`/almacen/siga/grupos`).then((response) => {
                this.entriesGrupos = response.data.grupos;
            });
        },
        async getClases() {
            await axios
                .get(`/almacen/siga/clases/${this.searchValues.GRUPO_BIEN}`)
                .then((response) => {
                    this.entriesClases = response.data.clases;
                });
        },
        async getFamilias() {
            await axios
                .get(
                    `/almacen/siga/familias/${this.searchValues.GRUPO_BIEN}/${this.searchValues.CLASE_BIEN}`
                )
                .then((response) => {
                    this.entriesFamilias = response.data.familias;
                });
        },
        async getRecords(newSearch = false) {
            if (newSearch) {
                this.pagination.current_page = 1;
            }
            this.loading_submit = true;
            await axios
                .get(`/almacen/siga/items/records?${this.getQueryParameters()}`)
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
            this.$emit("selected", item);
            this.close();
        },
        close() {
            this.showModal = false;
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
