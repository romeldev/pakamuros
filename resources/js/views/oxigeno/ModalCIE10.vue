<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="800px">
            <v-card>
                <v-card-title>
                    <h6>Buscar diagnósticos</h6>
                </v-card-title>
                <v-card-text class="pb-0">

                    <v-row>
                        <v-col cols="5" class="py-0">
                            <v-select
                                dense
                                filled
                                label="Buscar diagnóstico"
                                v-model="tipBusSelecDiag"
                                :items="tiposBusquedasDiag"
                                item-text="nombre"
                                item-value="id"
                                return-object
                                class="pr-4"
                            ></v-select>

                        </v-col>
                        <v-col cols="5" class="py-0">
                            <v-text-field
                                :error-messages="errors.CodigoCIE10"
                                v-model="paramBusDiag"
                                v-on:keyup.enter="searchDiagnostic()"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="2">
                            <v-btn color="primary" block dark class="align-content-end" @click="searchDiagnostic()">
                                <span class="fa fa-search"></span>
                            </v-btn>
                        </v-col>
                    </v-row>

                    <v-data-table
                        :headers="headers"
                        :items="diagnosticos"
                        :loading="loading"
                        loading-text="Consultando diagnosticos..."
                        class="elevation-1"
                        disable-pagination
                        :hide-default-footer="true"
                    >
                        <template v-slot:item.actions="{ item }">
                            <v-btn color="primary" fab x-small dark @click="addDiagnostic(item)">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template> </v-data-table
                    ><v-row>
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
                        ></v-pagination>
                    </v-col>
                </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar </v-btn>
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
        diagnosticos: [],
        diagnosticSelected: "",
        headers: [],

        tiposBusquedasDiag: [],
        tipBusSelecDiag: null,
        paramBusDiag: '',
        errors: [],
    }),
    watch: {
    },
    mounted() {
        this.headers = [
            {
                text: "Id",
                align: "start",
                sortable: false,
                value: "IdDiagnostico",
            },
            { text: "Descripción", value: "Descripcion" },
            { text: "Código CIE10", value: "CodigoCIE10" },
            { text: "", value: "actions", sortable: false },
        ];


        this.tiposBusquedasDiag = [
            { id: "CodigoCIE10", nombre: "Código CIE10" },
            { id: "Descripcion", nombre: "Descripción" },
        ];
        this.tipBusSelecDiag = { id: "CodigoCIE10", nombre: "Código CIE10" };
    },
    methods: {
        initialForm() {
            this.page = 1;
            this.totalPages = 0;
            this.diagnosticos = [];
        },
        searchDiagnostic() {
            this.loading = true;
            axios
                .post(`/api/diagnostico/buscar`, {
                    tipo: this.tipBusSelecDiag.id,
                    parametro: this.paramBusDiag,
                    page: this.page,
                    pagesize: this.pageSize,
                })
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.diagnosticos = data.diagnosticos.data;
                        this.totalPages = data.diagnosticos.last_page;
                    } else {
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
            this.searchDiagnostic();
        },

        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            this.searchDiagnostic();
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

<style></style>
