<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent :max-width="recogieron.length > 0 ? '80vw' : '60vw'">
            <v-card>
                <v-card-text>
                    <v-row>
                        <v-col :cols="recogieron.length > 0 ? '7' : '12'">
                            <v-card-title>Registro de persona que recoge los resultados
                            </v-card-title>
                            <v-tabs v-model="tab" @change="clearForm()">
                                <v-tab key="0">EXTERNO</v-tab>
                                <v-tab key="1">PERSONAL HOSPITALARIO</v-tab>
                                <v-tab key="2">PACIENTE</v-tab>
                                <v-tab-item key="0">
                                    <v-card-text class="pb-0">
                                        <v-row>
                                            <v-col cols="12">
                                                <v-text-field class="form-control my-0 py-0" label="Apellido y Nombres"
                                                    v-model="form.apell_nom"></v-text-field>
                                            </v-col>
                                            <v-col cols="3">
                                                <v-select v-model="form.tipo_persona" dense solo hide-details
                                                    single-line :items="personal_types" label="Tipo Personal"
                                                    item-text="descripcion" item-value="id"></v-select>
                                            </v-col>
                                            <v-col cols="3">
                                                <v-select v-model="form.tipo_doc" dense solo hide-details single-line
                                                    :items="doc_types" label="Tipo Documento" item-text="descripcion"
                                                    item-value="id"></v-select>
                                            </v-col>
                                            <v-col cols="6">
                                                <v-text-field class="my-0 py-0" label="N° Documento" required
                                                    type="number" :rules="rules" v-model="form.nro_doc"></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-tab-item>
                                <v-tab-item key="1">
                                    <v-col class="py-0" cols="12">
                                        <v-autocomplete dense filled clearable label="Personal hospitalario"
                                            v-model="personalSelected" :items="personal" return-object
                                            class="px-0 py-0">
                                        </v-autocomplete>
                                    </v-col>
                                </v-tab-item>
                                <v-tab-item key="2">
                                    <v-col class="py-0" cols="12">
                                        <v-autocomplete v-model="paciente" :items="pacientes" :loading="form.busy"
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
    data: () => ({
        api: "/lab/orden-recoge",
        tab: 1,
        showModal: false,
        ordenId: null,
        form: new Form({
            apell_nom: null,
            tipo_doc: "DNI",
            nro_doc: null,
            id_empleado: null,
            tipo_persona: "EXTERNO",
        }),
        doc_types: [
            { id: "DNI", descripcion: "DNI" },
            { id: "CEDULA", descripcion: "CEDULA" },
        ],
        personal_types: [
            { id: "EXTERNO", descripcion: "EXTERNO" },
            { id: "HOSPITALARIO", descripcion: "HOSPITALARIO" },
        ],
        pacientesRaw: [],
        paciente: null,
        searchP: null,
        descriptionLimit: 40,
        rules: [(v) => (v && v.length >= 8) || "Debe tener 8 dígitos como mínimo"],
        personalSelected: null,
        recogieron: [],
    }),
    watch: {
        searchP: async function (val) {
            if (this.pacientesRaw.length > 0) return;
            if (this.form.busy) return;
            this.form.busy = true;
            try {
                let { data } = await axios.post(`/api/paciente/listar-all-select`);
                this.pacientesRaw = data.personal;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
    },
    computed: {
        ...mapGetters({
            personal: "GET_EMPLEADOS",
        }),
        pacientes() {
            return this.pacientesRaw.map((entry) => {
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
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.recogieron = [];
            this.personalSelected = null;
            this.paciente = null;
            this.searchP = null;
            this.tab = 1;
        },
        async openForm(ordenId) {
            this.ordenId = ordenId;
            this.showModal = true;
            this.searchRecogieron();
        },
        addPersona() {
            const id = this.$store.getters.GET_USER_ID;
            this.form.id_empleado = id;
            if (this.personalSelected) {
                this.form.id_orden = this.ordenId;
                this.form.apell_nom = this.personalSelected.text;
                this.form.tipo_doc = "DNI";
                this.form.nro_doc = this.personalSelected.dni;
                this.form.tipo_persona = "HOSPITALARIO";
                this.save();
            } else if (
                this.form.apell_nom.length > 0 &&
                this.form.nro_doc.length > 0
            ) {
                this.form.id_orden = this.ordenId;
                this.form.apell_nom = this.form.apell_nom.toUpperCase();
                this.save();
            } else {
                this.swalMessage(
                    "Ingrese los datos de la persona que esta recogiendo los resultados"
                );
            }
        },
        async searchRecogieron() {
            try {
                let params = { ordenId: this.ordenId };
                let { data } = await axios.get(this.api, { params });
                this.recogieron = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async save() {
            try {
                await this.form.post(this.api);
                window.open(`/lab/orden/export/${this.ordenId}?onlyview=0`, "_blank");
                this.close();
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        close() {
            this.clearForm();
            this.showModal = false;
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
