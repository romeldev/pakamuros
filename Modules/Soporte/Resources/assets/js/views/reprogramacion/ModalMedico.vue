<template>
    <v-dialog v-model="showModal" width="60rem" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card>
                <v-card-title>
                   <v-icon>mdi mdi-doctor</v-icon> Buscar Profesional de la Salud

                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text>
                    <v-row class="pt-3" dense>
                        <v-col cols="12" sm="4" md="4">
                            <v-select
                                label="Tipo de búsqueda"
                                v-model="tipoBusquedaSelectMedico"
                                :items="tiposBusquedaMedico"
                                item-value="id"
                                item-text="nombre"
                                persistent-hint
                                return-object hide-details
                                outlined dense
                            ></v-select>
                        </v-col>
                        <v-col cols="10" sm="6" md="6">
                            <v-text-field
                                outlined dense
                                label="Buscar" clearable
                                :rules="reglaNull" hide-details
                                v-model="parametroBusqueda"
                                v-on:keyup.enter="search()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="2" sm="2" md="2">
                            <v-btn class="primary right" fab small @click="search()"><v-icon>mdi-magnify</v-icon></v-btn>
                        </v-col>
                        <v-col cols="12" sm="12" md="12" class="mb-2 ">
                            <v-data-table dense
                                :headers="headers"
                                :items="items"
                                :loading="loading"
                                disable-sort
                                loading-text="Consultando registros..."
                                class="elevation-2 rounded"
                                disable-pagination
                                :hide-default-footer="true"
                            >
                                <template v-slot:item.actions="{ item }">
                                    <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                                        @click="addDiagnostic(item)"
                                    >
                                        <v-icon small>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" sm="2" md="2">
                            <v-select dense outlined
                                v-model="pageSize"
                                :items="pageSizes"
                                hide-details="auto"
                                label="Ítems por página"
                                @change="handlePageSizeChange"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="10" md="10">
                            <v-pagination
                                v-model="page"
                                :length="totalPages"
                                total-visible="7"
                                next-icon="mdi-menu-right"
                                prev-icon="mdi-menu-left"
                                @input="handlePageChange"
                            ></v-pagination>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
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
            { id: "coleagiatura", nombre: "N° Colegiatura" },
            { id: "nombres", nombre: "Apellidos y Nombres" },
        ];

        // Opcion seleccionada del combo
        this.tipoBusquedaSelectMedico = { id: "nombres", nombre: "Apellidos y nombres" },

        // Tabla
        this.headers = [
            {
                text: "ID",
                align: "center",
                sortable: false,
                value: "id",
            },
            {text: "Apellidos y Nombres", value: "nombres"},
            {text: "N° Documento", value: "nro_documento", align: 'center'},
            {text: "Colegio", value: "des_colegio"},
            {text: "Colegiatura", value: "colegiatura", align: 'center'},
            {text: "Acciones", value: "actions", sortable: false, align: 'center'},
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
