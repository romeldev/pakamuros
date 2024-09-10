<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="850px">
            <v-card>
                <v-card-title>
                    <h6>BUSCAR INSUMO FARMACIA</h6>
                </v-card-title>
                <v-card-text class="pb-0">
                    <v-row dense>
                        <v-col cols="12" sm="10">
                            <v-text-field dense hide-details outlined clearable v-model="filters.Parametro"
                                label="CÓDIGO | DESCRIPCION" @keyup.enter="getRecordsByFilter(true)"></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="2">
                            <v-btn-toggle dense>
                                <v-btn @click="getRecordsByFilter(true)">
                                    <v-icon>mdi-magnify</v-icon>
                                </v-btn>

                                <v-btn @click="initialForm()">
                                    <v-icon>mdi-broom</v-icon>
                                </v-btn>
                            </v-btn-toggle>
                        </v-col>
                    </v-row>
                    <v-data-table :headers="headers" :items="items" :loading="loading" dense @dblclick:row="dblclick"
                        loading-text="Consultando pacientes..." class="elevation-1" disable-pagination
                        :hide-default-footer="true">
                        <template v-slot:item.actions="{ item }">
                            <v-btn color="primary" fab x-small dark @click="addItem(item)">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                    <v-row>
                        <v-col cols="4" sm="3">
                            <v-select v-model="pagination.per_page" :items="pageSizes" label="Elementos por página"
                                @change="handlePageSizeChange"></v-select>
                        </v-col>

                        <v-col cols="12" sm="9">
                            <v-pagination v-model="pagination.current_page" :length="pagination.last_page"
                                total-visible="7" next-icon="mdi-menu-right" prev-icon="mdi-menu-left"
                                @input="handlePageChange" class="align-content-end"></v-pagination>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: {
        apiResource: { type: String, default: "common" },
        metaService: { type: String, default: "getFarmInsumos" },
        withMov: { type: Boolean, default: false },
    },
    data: () => ({
        showModal: false,
        loading: false,
        filters: new Form({
            Parametro: null,
            Codigo: null,
        }),
        pagination: new Form({
            page: 1,
            current_page: 1,
            per_page: 15,
            total: 0,
            last_page: 0,
        }),
        pageSizes: [6, 9, 15, 30, 50, 100],
        items: [],
        headers: [],
        footerProps: [],
    }),
    mounted() {
        // Tabla
        this.headers = [
            {
                text: "Codigo",
                align: "start",
                sortable: false,
                value: "Codigo",
            },
            { text: "Insumo", value: "Nombre" },
            { text: "Precio", value: "PrecioDistribucion" },
            { text: "", value: "actions", sortable: false },
        ];

        this.footerProps = {
            "disable-items-per-page": true,
        };
    },
    methods: {
        initialForm() {
            this.items = [];
            this.pagination.clear();
            this.pagination.reset();
        },
        async handlePageChange(value) {
            this.pagination.page = value;
            await this.getRecordsByFilter();
        },
        async handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            await this.getRecordsByFilter();
        },
        async getRecordsByFilter(newSearch = false) {
            if (newSearch) {
                this.pagination.current_page = 1;
            }
            this.loading = await true;
            await this.getRecords();
            this.loading = await false;
        },
        getRecords() {
            return new Form()
                .get(`/${this.apiResource}?${this.getQueryParameters()}`)
                .then(({ data }) => {
                    this.items = data.data;
                    this.pagination.fillForce(data.meta);
                    this.pagination.per_page = parseInt(data.meta.per_page);
                    if (this.items.length === 1) {
                        this.addItem(this.items[0]);
                    }
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        getQueryParameters() {
            return QueryString.stringify({
                ...this.pagination.data(),
                ...this.filters.data(),
                service: this.metaService,
                withMov: this.withMov ? 1 : 0,
            });
        },
        openModal() {
            this.initialForm();
            this.showModal = true;
        },
        addItem(item) {
            this.$emit("selected", item);
            this.close();
        },
        close() {
            this.initialForm();
            this.filters.clear();
            this.filters.reset();
            this.showModal = false;
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
        dblclick(target, { item }) {
            this.addItem(item);
        },
    },
};
</script>

<style></style>
