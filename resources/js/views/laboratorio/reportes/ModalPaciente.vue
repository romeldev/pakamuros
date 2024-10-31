<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="850px">
            <v-card>
                <v-card-title><v-icon left>mdi-account-search</v-icon>
                    <h4>Buscar paciente</h4>

                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-2">

                    <v-row dense>
                        <v-col cols="12" sm="5" md="5">
                            <v-select
                                dense outlined clearable
                                label="Tipo Búsqueda"
                                v-model="tipBusSelecPac"
                                :items="tiposBusquedasPac"
                                item-value="id"
                                item-text="nombre"
                                persistent-hint
                                return-object
                                class="pr-4"
                            ></v-select>
                        </v-col>
                        <v-col cols="9" sm="5" md="5">
                            <v-text-field
                                ref="paciente_input_buscar"
                                :error-messages="errors.IdPaciente"
                                :rules="reglaNull" clearable
                                label="Buscar" dense outlined
                                v-model="paramBusPac"
                                v-on:keyup.enter="search()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="3" sm="2" md="2">
                            <v-btn color="primary" fab small class="align-content-end" @click="search()">
                                <v-icon>mdi-magnify</v-icon>
                            </v-btn>
                        </v-col>

                        <v-col cols="12" sm="12" md="12" class="mt-n5">
                            <v-data-table dense
                                :headers="headers"
                                :items="items"
                                disable-sort
                                :loading="loading"
                                loading-text="Consultando pacientes..."
                                class="mt-2 mb-2 elevation-2 rounded"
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
                        </v-col>

                        <v-col cols="12" sm="2" md="2">
                            <v-select outlined dense
                                v-model="pageSize"
                                :items="pageSizes"
                                label="Elementos por página"
                                @change="handlePageSizeChange"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="10" md="10">
                            <v-pagination
                                v-model="page" dense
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
                <!-- <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
                </v-card-actions> -->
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
                text: "ID",
                align: "center",
                sortable: false,
                value: "IdPaciente",
            },
            {text: "Apellidos y Nombres", value: "ApellidosNombres", align: 'center'},
            {text: "N° Documento", value: "NroDocumento", align: 'center'},
            {text: "N° Historia", value: "NroHistoriaClinica", align: 'center'},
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
