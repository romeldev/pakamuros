<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent :max-width="dialogWidth">
            <v-card>
                <v-card-title>
                    Listado de atenciones
                    <v-spacer />
                </v-card-title>
                <v-card-text class="pb-0">
                    <v-data-table :headers="headers" :items="items" :loading="loading" :items-per-page="5" sort-desc
                        loading-text="Consultando Atenciones..." class="elevation-1">
                        <template v-for="head in headers" v-slot:[`item.${head.value}`]="{ item }">
                            <slot :name="head.value" :item="item">
                                {{ item[head.value] }}
                            </slot>
                        </template>

                        <template v-slot:item.estadoCuentaText="{ item }">
                            <v-chip label x-small :color="item.id_estado_cuenta == 1 ? 'success' : 'error'"
                                v-text="item.estadoCuentaText">
                            </v-chip>
                        </template>
                        <template v-slot:item.servicioIngresoText="{ item }">
                            {{ item.ServicioActual ? item.ServicioActual : item.servicioIngresoText }}
                        </template>
                        <template v-slot:item.actions="{ item }">
                            <v-btn color="primary" fab x-small
                                :disabled="validateEstate ? (item.id_estado_cuenta != 1) : false"
                                @click="addAtencion(item)">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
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
        apiResource: { type: String, default: "/common" },
        metaService: { type: String, default: "getAtencionesByPacienteId" },
        dialogWidth: { type: String, default: "200rem" },
        validateEstate: { type: Boolean, default: false },
        hideFutures: { type: Boolean, default: false },
    },
    data: () => ({
        showModal: false,
        loading: false,
        items: [],
        pacienteId: null,
        headers: [],
    }),
    mounted() {
        this.headers = [
            {
                text: "Cuenta",
                align: "start",
                value: "IdCuentaAtencion",
            },
            { text: "Edad", value: "EdadText" },
            { text: "F. Ingreso", value: "FechaHoraIngreso" },
            { text: "F. Egreso", value: "FechaHoraEgreso" },
            { text: "Plan", value: "fuenteFinanciamientoText" },
            { text: "Servicio", value: "servicioIngresoText" },
            { text: "Médico", value: "medicoText" },
            { text: "Estado", value: "estadoCuentaText" },
            { text: "", value: "actions" },
        ];
    },
    methods: {
        initialForm() {
            this.items = [];
        },
        openModal(data) {
            this.pacienteId = data.IdPaciente;
            this.search();
            this.initialForm();
            this.showModal = true;
        },
        search() {
            this.loading = true;
            axios
                .get(this.apiResource, {
                    params: {
                        service: this.metaService,
                        IdPaciente: this.pacienteId,
                        hideFutures: this.hideFutures,
                    },
                })
                .then(({ data }) => {
                    if (data.length === 1) {
                        this.$emit("selected", data[0]);
                        this.close();
                    }
                    this.items = data;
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
                    this.loading = false;
                });
        },
        addAtencion(item) {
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
