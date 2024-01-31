<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="80vw">
            <v-card>
                <v-card-text>
                    <v-row justify="center">
                        <v-col class="text-center">
                            Exámenes disponibles
                            <v-icon>mdi-arrow-right-bold-outline</v-icon> Exámenes Actuales
                        </v-col>
                    </v-row>
                    <v-row>
                        <v-col cols="6">
                            <v-card>
                                <v-card-title>
                                    <v-spacer></v-spacer>
                                    <v-text-field v-model="searchItems" append-icon="mdi-magnify" label="Buscar" single-line
                                        hide-details></v-text-field>
                                </v-card-title>
                                <v-data-table :headers="headers" :items="items" :loading="loading" :search="searchItems"
                                    :footer-props="{
                                        'items-per-page-options': [5, 10, 15],
                                    }" :items-per-page="5">
                                    <template v-slot:item.actions="{ item }">
                                        <v-btn color="primary" fab x-small dark @click="add(item)">
                                            <v-icon>mdi-plus</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card>
                        </v-col>
                        <v-col cols="6">
                            <v-card>
                                <v-card-title>
                                    <v-spacer></v-spacer>
                                    <v-text-field v-model="searchItemsSelected" append-icon="mdi-magnify" label="Buscar"
                                        single-line hide-details></v-text-field>
                                </v-card-title>
                                <v-data-table :headers="headers" :items="itemsSelected" :loading="loading"
                                    :search="searchItemsSelected">
                                    <template v-slot:item.actions="{ item }">
                                        <v-btn color="error" fab x-small dark @click="remove(item)">
                                            <v-icon>mdi-minus</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="red darken-1" text @click="close()">Cancelar</v-btn>
                    <v-btn color="blue darken-1" :loading="loadingSave" outlined @click="save()">Guardar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: {
        showModal: { type: Boolean, default: false },
        searchParam: { type: Number / String },
        return: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        loadingSave: false,
        items: [],
        itemsSelected: [],
        headers: [],
        searchItems: "",
        searchItemsSelected: "",
    }),
    watch: {
        modalState(val) {
            if (val === true) {
                this.initialForm();
            }
        },
    },
    computed: {
        modalState: {
            get() {
                return this.showModal;
            },
            set(val) {
                this.$emit("update:showModal", val);
            },
        },
    },
    mounted() {
        this.headers = [
            { text: "Descripción", value: "Descripcion" },
            { text: "", value: "actions", width: "3rem" },
        ];
    },
    methods: {
        initialForm() {
            this.itemsSelected = [];
            this.controladorEvento();
        },
        controladorEvento() {
            var tipoVista = this.searchType;
            this.list();
            this.search();
        },
        search() {
            this.loading = true;
            axios
                .post(
                    `/api/laboratorio/examen-plantilla/listar-without-pruebas-por-id-orden`,
                    {
                        IdOrdenLaboratorio: this.searchParam,
                    }
                )
                .then(({ data }) => {
                    this.itemsSelected = data.resultado;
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
        list() {
            this.loading = true;
            axios
                .post(`/api/laboratorio/examen-plantilla/listar-without-id-orden`, {
                    IdOrdenLaboratorio: this.searchParam,
                })
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.items = data.resultado;
                    } else {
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
        save() {
            let id = this.$store.getters.GET_USER_ID;
            this.loadingSave = true;
            this.$store.dispatch("STORE_LOG", {
                accion: "click-editar-examenes",
                tabla: "Examenes",
                id_referencia: this.searchParam,
                detalle: {
                    FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
                    detalles: this.itemsSelected,
                },
                id_empleado: id,
            });
            axios
                .post(`/api/laboratorio/editar/examenes`, {
                    IdOrdenLaboratorio: this.searchParam,
                    examenes: this.itemsSelected,
                    IdEmpleado: id,
                })
                .then(({ data }) => {
                    this.modalState = false;
                    this.$emit("update:return", true);
                    Toast.fire({
                        icon: "success",
                        title: data.message,
                    });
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
                })
                .finally(() => {
                    this.loadingSave = false;
                });
        },
        add(item) {
            let index = this.items.indexOf(item);
            var itemRemovido = this.items.splice(index, 1);
            this.itemsSelected.push(itemRemovido[0]);
        },
        addAll() {
            this.items.map((item) => {
                this.itemsSelected.push(item);
            });
            this.items = [];
        },
        remove(item) {
            if (
                item.IdEmpleadoValido === undefined ||
                item.IdEmpleadoValido === null
            ) {
                Swal.fire({
                    title: "Estas seguro?",
                    text: "Si hay datos ingresados en este examen, estos se borraran permanentemente!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, borrar examen!",
                    cancelButtonText: "Cancelar",
                }).then((result) => {
                    if (result.isConfirmed) {
                        let index = this.itemsSelected.findIndex(
                            (x) => x.Descripcion === item.Descripcion
                        );
                        var itemRemovido = this.itemsSelected.splice(index, 1);
                        this.items.push(itemRemovido[0]);
                    }
                });
            } else {
                Toast.fire({
                    icon: "warning",
                    title: "Los exámenes validados no pueden ser eliminados",
                });
            }
        },
        removeAll() {
            this.items = this.itemsSelected;
            this.itemsSelected = [];
        },
        close() {
            this.items = [];
            this.itemsSelected = [];
            this.$emit("update:return", false);
            this.modalState = false;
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
