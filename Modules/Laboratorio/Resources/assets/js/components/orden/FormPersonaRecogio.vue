<template>
    <v-row justify="center">
        <v-dialog v-model="modalState" persistent :max-width="recogieron.length > 0 ? '80vw' : '60vw'">
            <v-card>
                <v-card-text>
                    <v-row>
                        <v-col :cols="recogieron.length > 0 ? '7' : '12'">
                            <v-card-title>Registro de persona que recoge los resultados
                            </v-card-title>
                            <v-tabs v-model="tab" @change="initialForm()">
                                <v-tab key="0">EXTERNO</v-tab>
                                <v-tab key="1">PERSONAL HOSPITALARIO</v-tab>
                                <v-tab key="2">PACIENTE</v-tab>
                                <v-tab-item key="0">
                                    <v-card-text class="pb-0">
                                        <v-row>
                                            <v-col cols="12">
                                                <v-text-field class="form-control my-0 py-0" label="Apellido y Nombres"
                                                    v-model="persona.apell_nom"></v-text-field>
                                            </v-col>
                                            <v-col cols="3">
                                                <v-select v-model="persona.tipo_persona" dense solo hide-details single-line
                                                    :items="personal_types" label="Tipo Personal" item-text="descripcion"
                                                    item-value="id"></v-select>
                                            </v-col>
                                            <v-col cols="3">
                                                <v-select v-model="persona.tipo_doc" dense solo hide-details single-line
                                                    :items="doc_types" label="Tipo Documento" item-text="descripcion"
                                                    item-value="id"></v-select>
                                            </v-col>
                                            <v-col cols="6">
                                                <v-text-field class="my-0 py-0" label="N° Documento" required type="number"
                                                    :rules="rules" v-model="persona.nro_doc"></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-tab-item>
                                <v-tab-item key="1">
                                    <v-col class="py-0" cols="12">
                                        <v-autocomplete dense filled clearable label="Personal hospitalario"
                                            v-model="personalSelected" :items="personal" return-object class="px-0 py-0">
                                        </v-autocomplete>
                                    </v-col>
                                </v-tab-item>
                                <v-tab-item key="2">
                                    <v-col class="py-0" cols="12">
                                        <v-autocomplete v-model="paciente" :items="pacientes" :loading="isLoading"
                                            :search-input.sync="searchP" hide-no-data item-text="ApellidosNombres"
                                            item-value="DNI" label="Pacientes"
                                            placeholder="Ingresa apellidos y nombres para buscar"
                                            prepend-icon="mdi-account-search" clearable return-object></v-autocomplete>
                                    </v-col>
                                </v-tab-item>
                            </v-tabs>
                        </v-col>
                        <v-col cols="5" v-if="recogieron.length > 0">
                            <table width="100%">
                                <thead>
                                    <tr>
                                        <th colspan="2" class="pb-4 pt-3">
                                            Personas que han recogido los resultados
                                        </th>
                                    </tr>
                                    <tr>
                                        <th width="55%">Apellidos y Nombres</th>
                                        <th width="20%">Tipo</th>
                                        <th width="25%">Fecha impresión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index_r) in recogieron" :key="index_r"
                                        class="border-top border-bottom">
                                        <td>
                                            <div style="font-size: 0.6rem !important;">{{ item.apell_nom }}</div>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.6rem !important;">{{ item.tipo_persona }}</div>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.6rem !important;">{{ item.fecha_creacion }}</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-btn color="error" @click="close()"> Cerrar </v-btn>
                    <v-spacer></v-spacer>
                    <v-btn color="primary" @click="addPersona()"> Generar reporte </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
export default {
    props: {
        showModal: { type: Boolean, default: false },
        ordenId: { type: Number / String },
        return: { type: Boolean, default: false },
    },
    data: () => ({
        tab: 1,
        isLoading: false,
        persona: {
            apell_nom: "",
            tipo_doc: "DNI",
            nro_doc: "",
            id_empleado: "",
            tipo_persona: "EXTERNO",
        },
        doc_types: [
            { id: "DNI", descripcion: "DNI" },
            { id: "CEDULA", descripcion: "CEDULA" },
        ],
        personal_types: [
            { id: "EXTERNO", descripcion: "EXTERNO" },
            { id: "HOSPITALARIO", descripcion: "HOSPITALARIO" },
        ],
        entries: [],
        paciente: null,
        searchP: null,
        descriptionLimit: 40,
        rules: [(v) => (v && v.length >= 8) || "Debe tener 8 dígitos como mínimo"],
        personalSelected: null,
        errors: null,
        recogieron: [],
    }),
    watch: {
        ...mapGetters({
            personal: "GET_EMPLEADOS",
        }),
        modalState(val) {
            if (val === true) {
                this.initialForm();
                this.searchRecogieron();
            }
        },
        paciente(val) {
            if (val) {
                this.persona.id_orden = this.ordenId;
                this.persona.apell_nom = val.ApellidosNombres;
                this.persona.tipo_doc = "DNI";
                this.persona.nro_doc = val.DNI;
                this.persona.tipo_persona = "PACIENTE";
            } else {
                this.initialForm();
            }
        },
        searchP(val) {
            if (this.pacientes.length > 0) return;

            // Items have already been requested
            if (this.isLoading) return;

            this.isLoading = true;
            axios
                .post(`/api/paciente/listar-all-select`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.entries = data.personal;
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .finally(() => (this.isLoading = false));
        },
    },
    computed: {
        ...mapGetters({
            personal: "GET_EMPLEADOS",
        }),
        modalState: {
            get() {
                return this.showModal;
            },
            set(val) {
                this.$emit("update:showModal", val);
            },
        },
        pacientes() {
            return this.entries.map((entry) => {
                const ApellidosNombres =
                    entry.ApellidosNombres.length > this.descriptionLimit
                        ? entry.ApellidosNombres.slice(0, this.descriptionLimit) + "..."
                        : entry.ApellidosNombres;

                return Object.assign({}, entry, { ApellidosNombres });
            });
        },
    },
    mounted() {
        this.fetchEmpleados();
    },
    methods: {
        ...mapActions({
            fetchEmpleados: "FETCH_EMPLEADOS",
        }),
        initialForm() {
            this.persona = {
                id_orden: null,
                apell_nom: "",
                id_empleado: null,
                tipo_doc: "DNI",
                nro_doc: "",
                tipo_persona: "EXTERNO",
            };
            this.paciente = null;
            this.searchP = null;
            //
        },
        addPersona() {
            const id = this.$store.getters.GET_USER_ID;
            this.persona.id_empleado = id;
            if (this.personalSelected) {
                this.persona.id_orden = this.ordenId;
                this.persona.apell_nom = this.personalSelected.text;
                this.persona.tipo_doc = "DNI";
                this.persona.nro_doc = this.personalSelected.dni;
                this.persona.tipo_persona = "HOSPITALARIO";
                this.save();
            } else if (
                this.persona.apell_nom.length > 0 &&
                this.persona.nro_doc.length > 0
            ) {
                this.persona.id_orden = this.ordenId;
                this.persona.apell_nom = this.persona.apell_nom.toUpperCase();
                this.save();
            } else {
                this.swalMessage(
                    "Ingrese los datos de la persona que esta recogiendo los resultados"
                );
            }
        },
        async searchRecogieron() {
            axios
                .post(`/api/laboratorio/orden-recogida/recogieron-list`, {
                    ordenId: this.ordenId,
                })
                .then(({ data }) => {
                    if (data.status == 200) {
                        this.recogieron = data.recogieron;
                    }
                });
        },
        save() {
            axios
                .post("/api/laboratorio/orden-recogida/store", this.persona)
                .then(({ data }) => {
                    if (data.status == "200") {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        this.cambiarEstadoImpresion();
                        window.open(
                            `/laboratorio/orden/resultado/exportar/${this.ordenId}`,
                            "_blank"
                        );
                        this.close();
                    }
                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });
                    if (error.response.status == 422) {
                        //console.log(errors);
                        this.errors = error.response.data.errors;
                    } else {
                        this.close();
                    }
                    // console.log(error.config);
                });
        },
        cambiarEstadoImpresion() {
            this.loading = true;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            axios
                .post(`/api/laboratorio/orden/estado/impreso`, {
                    IdOrdenLaboratorio: this.ordenId,
                    IdEmpleado: id,
                })
                .then(({ data }) => {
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
                });
        },
        close() {
            this.$emit("update:showModal", false);
            this.personalSelected = null;
            this.tab = 1;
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
