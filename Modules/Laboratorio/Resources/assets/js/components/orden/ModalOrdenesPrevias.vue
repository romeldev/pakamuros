<template>
    <v-dialog v-model="showModal" persistent max-width="80vw">
        <v-card>
            <v-window v-model="step">
                <v-window-item :value="1">
                    <v-card-title class="py-0 my-0 red--text">
                        {{
                            `${paciente.ApellidosNombres} TIENE LAS SIGUIENTES ORDENES REGISTRADAS DURANTE LAS 24HRS PREVIAS`
                        }}
                    </v-card-title>
                    <v-card-text class="pb-0">
                        <v-data-table :headers="headers" :items="ordenesPrevias" :loading="loading" class="elevation-1"
                            loading-text="Consultando items..." item-key="IdOrdenLaboratorio">
                            <template v-slot:item.Estado="{ item }">
                                <v-chip class="ma-2 py-0 my-0" :color="getColor(item)" label x-small dark text-color="white"
                                    v-text="item.Estado">
                                </v-chip>
                                <v-chip class="ma-2 py-0 my-0" :color="getColorImpresion(item)" label outlined x-small dark
                                    :text-color="getColorImpresion(item)">
                                    {{
                                        `${item.NumeroImpresion === 0 ? "" : item.NumeroImpresion
                                            } ${item.EstadoImpresion}`
                                    }}
                                </v-chip>
                            </template>
                            <template v-slot:item.DescripcionServicio="{ item }">
                                <v-icon v-if="isEmergencia(item)" color="error" left dark title="Emergencia">
                                    mdi-alert-decagram-outline
                                </v-icon>
                                {{ item.DescripcionServicio }}
                            </template>
                            <template v-slot:item.areas="{ item }">
                                <div v-for="(area, i) in depurarAreas(item.areas)" :key="i" class="py-0 my-0">
                                    <span style="font-size: 0.6rem" class="py-0 my-0">{{
                                        area.Nombre
                                    }}</span>
                                </div>
                            </template>
                            <template v-slot:item.actions="{ item }">
                                <v-btn @click="downloadInformePaciente(item)">
                                    <v-icon color="green" left dark> mdi-file-document </v-icon>
                                    Reporte completo
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-card-text>
                </v-window-item>
            </v-window>
            <v-card-actions>
                <v-alert prominent text type="info" class="py-0 my-0">
                    Si la orden de su interés se encuentra registrada visualice el reporte completo o
                    modifique los datos de la misma en la ventana principal. Caso contrario cierre esta mensaje y continue
                    con
                    el proceso de registro de ordenes
                    (La tabla muestra solo las ordenes registradas con 24hrs de anterioridad)
                </v-alert>
            </v-card-actions>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="green darken-1" text @click="close()"> Cerrar </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>
export default {
    props: {
        showModal: { type: Boolean, default: false },
        paciente: { type: Object / Array },
        ordenesPrevias: { type: Object / Array },
    },
    data: () => ({
        loading: false,
        step: 1,
        searchValue: "",
        headers: [],
    }),
    watch: {
        modalState(val) {
            if (val === true) {
                this.controladorEvento();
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
                this.searchValue = "";
            },
        },
    },
    mounted() {
        this.headers = [
            { text: "N° Orden", value: "IdOrdenLaboratorio" },
            { text: "Estados", value: "Estado", width: "5rem" },
            { text: "N° Doc.", value: "NroDocumento" },
            { text: "Apell. y Nomb.", value: "ApellidosNombres" },
            { text: "Servicio", value: "DescripcionServicio" },
            { text: "Areas", value: "areas" },
            { text: "Fecha", value: "FechaCreacion" },
            { text: "Acciones", value: "actions", sortable: false },
        ];
    },
    methods: {
        initialForm() {
            this.itemsSelected = [];
            this.controladorEvento();
        },
        controladorEvento() {
            // this.search();
        },
        close() {
            this.items = [];
            this.itemsSelected = [];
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
        depurarAreas(areas) {
            let set = new Set(areas.map(JSON.stringify));
            return Array.from(set).map(JSON.parse);
        },
        getColor({ Estado }) {
            switch (Estado) {
                case "Ingresado":
                    return "blue";
                    break;
                case "Procesando":
                    return "amber";
                    break;
                case "Completado":
                    return "green accent-3";
                    break;
                default:
                    return "amber";
                    break;
            }
        },
        getColorImpresion({ EstadoImpresion }) {
            switch (EstadoImpresion) {
                case "Impreso":
                    return "black";
                    break;
                case "No Impreso":
                    return "red";
                    break;
                default:
                    return "red";
                    break;
            }
        },
        isEmergencia({ tipo_servicio }) {
            if (tipo_servicio != null) {
                switch (tipo_servicio.IdTipoServicio) {
                    case 2:
                        return true;
                        break;
                    case 4:
                        return true;
                        break;
                    default:
                        return false;
                        break;
                }
            } else {
                return false;
            }
        },
        downloadInformePaciente(item) {
            window.open(
                `/laboratorio/orden/resultado/exportar/${item.IdOrdenLaboratorio}`,
                "_blank"
            );
            /*if (item.Estado === "Completado") {
              this.cambiarEstadoImpresion(item);
            }*/
        },
    },
};
</script>

<style></style>
