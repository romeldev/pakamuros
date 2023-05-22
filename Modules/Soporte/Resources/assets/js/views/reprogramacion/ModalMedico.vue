<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="850px">
            <v-card>
                <v-card-title>
                    <h6>Buscar médico</h6>
                </v-card-title>
                <v-card-text class="pb-0">

                    <v-row>
                        <v-col cols="5" class="py-0">
                            <v-select
                                dense
                                filled
                                label="Tipo de búsqueda"
                                v-model="tipoBusquedaSelectMedico"
                                :items="tiposBusquedaMedico"
                                item-value="id"
                                item-text="nombre"
                                persistent-hint
                                return-object
                                class="pr-4"
                            ></v-select>
                        </v-col>
                        <v-col cols="5"class="py-0">
                            <v-text-field
                                :rules="reglaNull"
                                v-model="parametroBusqueda"
                                v-on:keyup.enter="search()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="2">
                            <v-btn color="primary" block dark class="align-content-end" @click="search()">
                                <span class="fa fa-search"></span>
                            </v-btn>
                        </v-col>
                    </v-row>


                    <v-data-table
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        loading-text="Consultando registros..."
                        class="elevation-1"
                        disable-pagination
                        :hide-default-footer="true"
                    >
                        <template v-slot:item.actions="{ item }">
                            <v-btn
                                color="primary"
                                fab
                                x-small
                                dark
                                @click="addDiagnostic(item)"
                            >
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table
                    >
                    <v-row>
                        <v-col cols="4" sm="3">
                            <v-select
                                v-model="pageSize"
                                :items="pageSizes"
                                label="Elementos por página"
                                @change="handlePageSizeChange"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="9">
                            <v-pagination
                                v-model="page"
                                :length="totalPages"
                                total-visible="7"
                                next-icon="mdi-menu-right"
                                prev-icon="mdi-menu-left"
                                @input="handlePageChange"
                                class="align-content-end"
                            ></v-pagination>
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
    props: ["showModal", "return"],
    data: () => ({
        page: 1,
        totalPages: 0,
        loading: false,
        pageSize: 6,
        pageSizes: [3, 6, 9],
        items: [],
        headers: [],
        footerProps: [],
        tipoBusquedaSelectMedico: {},
        tiposBusquedaMedico: [],
        parametroBusqueda: "",
        reglaNull: [],
        errors: [],

    }),
    watch: {
        showModal(val) {
            if (val === true) { this.parametroBusqueda = ''; }
        }
    },
    mounted() {
        // Combo
        this.tiposBusquedaMedico = [
            { id: "coleagiatura", nombre: "N° colegiatura" },
            { id: "nombres", nombre: "Apellidos y nombres" },
        ];

        // Opcion seleccionada del combo
        this.tipoBusquedaSelectMedico = { id: "nombres", nombre: "Apellidos y nombres" },

        // Tabla
        this.headers = [
            {
                text: "Id",
                align: "start",
                sortable: false,
                value: "id",
            },
            {text: "Apellidos y Nombres", value: "nombres"},
            {text: "N° Documento", value: "nro_documento"},
            {text: "Colegio", value: "des_colegio"},
            {text: "Colegiatura", value: "colegiatura"},
            {text: "", value: "actions", sortable: false},
        ];

        this.footerProps = {
            'disable-items-per-page': true
        };
    },
    methods: {
        initialForm() {
            this.page = 1;
            this.totalPages = 0;
            this.items = [];
        },
        search() {
            this.loading = true;
            this.items = [];
            axios
                .post('/api/oxigeno/medico/search', {
                    tipo: this.tipoBusquedaSelectMedico.id,
                    parametro: this.parametroBusqueda,
                    page: this.page,
                    pagesize: this.pageSize,
                })
                .then(({data}) => {
                    if (data.message == "OK")
                    {
                        this.items = data.output.data;
                        this.totalPages = data.output.last_page;
                    } else
                    {
                        this.totalPages = 0;
                        this.swalMessage(data.message);
                    }
                    this.loading = false;
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },

        handlePageChange(value) {
            this.page = value;
            this.search();
        },

        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            this.search();
        },
        addDiagnostic(item) {
            this.$emit("update:return", item);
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

<style>
</style>
