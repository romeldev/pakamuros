<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="70rem">
            <v-card>
                <v-card-title class="d-flex align-center">
                    <v-icon left>mdi-account-search</v-icon>
                    Listado de Atenciones &nbsp;&nbsp;

                    <v-text-field outlined clearable dense
                        v-model="searchText"
                        label="Buscar" class="mb-n6"
                        >
                        <!-- style="height: 50px;" -->
                    </v-text-field>
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort dense
                        :loading="loading"
                        :search="searchText"
                        :items-per-page="5"
                        sort-desc
                        loading-text="Consultando Atenciones..."
                        class="elevation-1"
                    >
                        <template v-slot:item.actions="{ item }">
                            <v-btn
                                color="primary"
                                fab
                                x-small
                                dark
                                @click="addAtencion(item)"
                            >
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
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
    props: ["showModal", "searchParam", "return"],
    data: () => ({
        loading: false,
        searchText: '',
        items: [],
        headers: [],
    }),
    watch: {
        showModal(val) {
            if (val == true) {
                this.search();
            }
        },
    },
    mounted() {
        this.headers = [
            {
                text: "Cuenta",
                align: "center",
                value: "IdCuentaAtencion",
            },
            {text: "Edad", value: "Edad", align: 'center'},
            {text: "F. Ingreso", value: "FechaIngreso", align: 'center'},
            {text: "F. Egreso", value: "FechaEgreso", align: 'center'},
            {text: "Plan", value: "FuenteFinanciamiento", align: 'center'},
            {text: "Consultorio", value: "Servicio"},
            {text: "N° Ordenes", value: "NroOrdenes", align: 'center'},
            {text: "P. de la Salud", value: "Medico"},
            {text: "Acciones", value: "actions", align: 'center'},
        ];
    },
    methods: {
        initialForm() {
            this.items = [];
        },
        search() {
            this.loading = true;
            axios
                .post(`/api/laboratorio/atencion/buscar`, {
                    parametro: this.searchParam,
                })
                .then(({data}) => {
                    if (data.message == "OK") {
                        if (data.atenciones.length === 1) {
                            this.$emit("update:return", data.atenciones[0]);
                            this.close();
                        }
                        this.items = data.atenciones;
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
        addAtencion(item) {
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
