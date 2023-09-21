<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="850px">
            <v-card>
                <v-card-title>
                    <h6>Buscar paciente</h6>
                </v-card-title>
                <v-card-text class="pb-0">

                    <v-row>
                        <v-col cols="5" class="py-0">
                            <v-select
                                dense
                                filled
                                label="Tip. Busq. Paciente"
                                v-model="tipBusSelecPac"
                                :items="tiposBusquedasPac"
                                item-value="id"
                                item-text="nombre"
                                persistent-hint
                                return-object
                                class="pr-4"
                            ></v-select>
                        </v-col>
                        <v-col cols="5" class="py-0">
                            <v-text-field
                                ref="paciente_input_buscar"
                                :error-messages="errors.IdPaciente"
                                :rules="reglaNull"
                                v-model="paramBusPac"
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
                        loading-text="Consultando pacientes..."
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
        tipBusSelecPac: {},
        tiposBusquedasPac: [],
        paramBusPac: "",
        reglaNull: [],
        errors: [],

    }),
    watch: {
        showModal(val) {
            if (val == true) {
                this.paramBusPac = "";
                this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };
            }
        },
    },
    mounted() {
        // Combo
        this.tiposBusquedasPac = [
            { id: "NroHistoriaClinica", nombre: "Historia Clínica" },
            { id: "NroDocumento", nombre: "N° Documento" },
            { id: "ApeNom", nombre: "Apellidos y nombres" },
            { id: "IdPaciente", nombre: "ID de Paciente" },
        ];

        // Opcion seleccionada del combo
        this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };

        // Tabla
        this.headers = [
            {
                text: "Id",
                align: "start",
                sortable: false,
                value: "IdPaciente",
            },
            {text: "Apellidos y Nombres", value: "ApellidosNombres"},
            {text: "N° Documento", value: "NroDocumento"},
            {text: "N° Historia", value: "NroHistoriaClinica"},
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
                .post('/api/paciente/buscar', {
                    tipo: this.tipBusSelecPac.id,
                    parametro: this.paramBusPac,
                    page: this.page,
                    pagesize: this.pageSize,
                })
                .then(({data}) => {
                    if (data.message == "OK")
                    {
                        // if (data.pacientes.data.length === 1) {
                        //     this.$emit("update:return", data.pacientes.data[0]);
                        //     this.close();
                        // }
                        this.items = data.pacientes.data;
                        this.totalPages = data.pacientes.last_page;
                    } else
                        {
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
