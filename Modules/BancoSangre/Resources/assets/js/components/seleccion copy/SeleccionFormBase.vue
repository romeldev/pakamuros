<template>
    <c-resource-form :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="loading" :saving="saving"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:body>
            <div class="row">
                <div class="p-1 col-12">
                    <v-text-field dense outlined hide-details="auto" v-model="form.pacienteGalenhos" label="Paciente"
                        append-icon="mdi-account-search-outline" clearable clear-icon="mdi-close-circle"
                        :readonly="readonly" @click:append="$refs.don_mdl_pac.openModal()" @click:clear="limpiarPostulante"
                        v-on:keyup.enter="$refs.don_mdl_pac.openModal()"></v-text-field>
                </div>
                <div class="p-1 col-12">
                    <div class="p-2 row">
                        <div class="p-1 col-sm-4 col-lg-3">
                            <v-text-field dense outlined type="date" v-model="form.fechaSolicitud" label="Fecha"
                                hide-details="auto" :error="form.errors.has('fechaSolicitud')"
                                :error-messages="form.errors.get('fechaSolicitud')" :readonly="readonly"></v-text-field>
                        </div>
                        <div class="p-1 col-sm-4 col-lg-3">
                            <v-text-field dense outlined type="time" v-model="form.horaSolicitud" label="Fecha"
                                hide-details="auto" :error="form.errors.has('horaSolicitud')"
                                :error-messages="form.errors.get('horaSolicitud')" :readonly="readonly"></v-text-field>
                        </div>
                        <div class="p-1 col-sm-4 col-lg-3">
                            <v-select v-model="form.tipodonante_id" :items="meta.tipos_donante" dense outlined
                                label="Tipo Donante" hide-details="auto" :error="form.errors.has('tipodonante_id')"
                                :error-messages="form.errors.get('tipodonante_id')" :readonly="readonly"></v-select>
                        </div>
                    </div>
                </div>
                <div class="p-1 col-sm-6">
                    <div class="p-2 row">
                        <div class="p-1 col-sm-12">
                            <v-text-field dense outlined hide-details="auto" v-model="postulante.apellidosnombres"
                                label="Donante" append-icon="mdi-account-search-outline" clearable
                                clear-icon="mdi-close-circle" :readonly="readonly"
                                @click:append="$refs.don_mdl_don.openModal()" @click:clear="limpiarPostulante"
                                v-on:keyup.enter="$refs.don_mdl_don.openModal()"></v-text-field>
                        </div>
                        <!-- box_id -->
                        <div class="p-1 col-sm-4">
                            <v-text-field dense outlined v-model="postulante.sexo" label="Sexo*" hide-details="auto"
                                readonly></v-text-field>
                        </div>

                        <div class="p-1 col-sm-3">
                            <v-text-field dense outlined v-model="form.edad_postulante_anos" label="Edad*"
                                hide-details="auto" readonly></v-text-field>
                        </div>
                        <div class="p-1 col-sm-5">
                            <v-select dense outlined v-model="postulante.idEstadoCivil" :items="meta.estados_civil"
                                label="Estado Civil" hide-details="auto" :error="form.errors.has('idEstadoCivil')"
                                :error-messages="form.errors.get('idEstadoCivil')" :readonly="readonly"
                                @change="postulante.isUpdated = true"></v-select>
                        </div>
                        <div class="p-1 col-sm-6">
                            <v-autocomplete dense outlined v-model="postulante.idTipoOcupacion" :items="meta.ocupaciones"
                                label="Ocupación" hide-details="auto" :error="form.errors.has('idTipoOcupacion')"
                                :error-messages="form.errors.get('idTipoOcupacion')" :readonly="readonly"
                                @change="postulante.isUpdated = true"></v-autocomplete>
                        </div>

                        <div class="p-1 col-sm-6">
                            <v-text-field dense outlined v-model="postulante.telefono" label="Telefono*" hide-details="auto"
                                :error="form.errors.has('telefono')" :error-messages="form.errors.get('telefono')"
                                :readonly="readonly" @change="postulante.isUpdated = true"></v-text-field>
                        </div>

                        <div class="p-1 col-sm-12">
                            <v-text-field dense outlined v-model="postulante.email" label="Correo*" hide-details="auto"
                                :error="form.errors.has('email')" :error-messages="form.errors.get('email')"
                                :readonly="readonly" @change="postulante.isUpdated = true"></v-text-field>
                        </div>
                    </div>
                </div>
                <div class="p-1 col-sm-6">
                    <div class="p-2 row">
                        <!-- printers -->
                        <div class="p-1 col-12">
                            <viajesform @add="form.viajes.push($event)"></viajesform>
                            <v-data-table dense :headers="tableHeaders" :items="form.viajes" class="elevation-1"
                                disable-sort disable-pagination disable-filtering hide-default-footer>
                                <template v-slot:[`item.action`]="{ item, index }">
                                    <v-btn icon small v-if="item.edit" title="Eliminar" @click="removeTable(item, index)">
                                        <v-icon small>mdi-close</v-icon>
                                    </v-btn>
                                </template>
                            </v-data-table>
                            <small class="error--text" v-if="form.errors.has('tables')"
                                v-html="form.errors.get('tables')"></small>
                        </div>
                    </div>
                </div>
                <div class="p-1 col-12">
                    <v-textarea v-model="form.otros" dense rows="2" outlined label="Otros" hide-details="auto"></v-textarea>
                </div>
            </div>
            <c-modal-paciente ref="don_mdl_pac" @selected="cargarPaciente($event)"></c-modal-paciente>
            <c-modal-paciente ref="don_mdl_don" @selected="cargarDonante($event)"></c-modal-paciente>
        </template>
    </c-resource-form>
</template>
<script>
import viajesform from "./ViajeForm.vue";
export default {
    props: { apiResource: { type: String } },
    components: { viajesform },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SELECCIÓN DEL DONANTE",
        dialog: false,
        dialogWidth: "60rem",
        resource: "floors",
        metaService: "getMetaCRUDDonacion", //si es null no hace request
        headers: "",
        meta: [],
        loading: false,
        saving: false,
        item: null,
        action: "create",
        form: new Form({
            id: null,
            postulante_id: null,
            edad_postulante_anos: null,
            postulante: {},
            fechaSolicitud: Moment().format("YYYY-MM-DD"),
            horaSolicitud: Moment().format("HH:mm"),
            codigoPostulante: null,
            estadoexamenfisico_id: null,
            obser_examenFisico: null,
            precalificacion_id: null,
            motivoRetorno: null,
            tiempoRetorno: null,
            fechaRetorno: null,
            motivoDefinitivo: null,
            fechaPrecalifica: null,
            fechaUltimaMenstruación: null,
            fechaUltimoParto: null,
            numGestaciones: null,
            tipodonante_id: null,
            calificadonante_id: null,
            id_pacienteGalenhos: null,
            pacienteGalenhos: null,
            viajes: [],
            otros: null,
        }),
        postulante: new Form({
            IdPaciente: null,
            apellidosnombres: null,
            sexo: null,
            fecha_nac: null,
            edad: null,
            procedencia: null,
            idEstadoCivil: null,
            domicilio: null,
            distrito: null,
            provincia: null,
            departamento: null,
            idTipoOcupacion: null,
            telefono: null,
            email: null,
            lugar_trabajo: null,
            isUpdated: false,
        }),
        tableHeaders: [
            { value: "lugar", text: "Lugar" },
            { value: "valorPermanencia", text: "Duracion", width: "2rem" },
            { value: "permanencia", text: "permanencia" },
            { value: "fechaViaje", text: "Fecha" },
            { value: "action", text: "", width: "2rem" },
        ],
    }),
    computed: {
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        closeForm() {
            this.dialog = false;
            this.form.clear();
            this.form.reset();
            this.postulante.clear();
            this.postulante.reset();
        },
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = data.action;
            this.item = data.item;
            if (this.item) {
                if (this.showRequest) {
                    this.item = await this.getItem(this.item.id);
                } else {
                    this.item = JSON.parse(JSON.stringify(this.item));
                }
                this.cargarDonante(this.item.postulante.paciente)
                this.form.fill(this.item);
            }
        },
        async getMeta() {
            if (!this.metaService) return;
            try {
                const params = { service: this.metaService };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                Toastr.error(params.service);
            }
        },

        async submit(data) {
            try {
                this.form.clear();
                this.saving = true;

                if (
                    this.action === "delete" &&
                    !confirm("¿Realmente desea eliminar el registro?")
                )
                    return;

                this.form.postulante = this.postulante.data();

                const { data } = await this.form.req(
                    `/${this.apiResource}`,
                    this.action
                );

                if (this.action === "create") {
                    Toastr.success("registro creado!");
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                }

                this.$emit("submited");
                this.closeForm();
            } catch (error) {
                if (
                    !error.response ||
                    (error.response && error.response.status !== 422)
                ) {
                    this.$store.dispatch("SWAL_MESSAGE", {
                        message: error.response.data,
                    });
                }

                if (error.response && error.response.status === 422) {
                    if (this.form.errors.has("box_error"))
                        this.$store.dispatch("SWAL_MESSAGE", {
                            message: this.form.errors.get("box_error"),
                        });
                }
            } finally {
                this.saving = false;
            }
        },
        cargarPaciente(data) {
            this.form.id_pacienteGalenhos = data.IdPaciente;
            this.form.pacienteGalenhos = data.ApellidosNombres;
        },
        cargarDonante(data) {
            this.form.postulante_id = data.IdPaciente;
            this.form.edad_postulante_anos = data.Edad;
            this.getPostulante(data.IdPaciente);
            this.postulante.fillForce(data);
            this.postulante.isUpdated = false;
            //this.setpostulante = data;
        },
        limpiarPostulante() {
            this.postulante.clear();
            this.postulante.reset();
            this.form.postulante_id = null;
            this.form.edad_postulante_anos = null;
            this.form.viajes = [];
        },
        getPostulante(paciente_id) {
            axios
                .get(`/bancosangre/donacion/postulante/by_paciente_id/${paciente_id}`)
                .then(({ data }) => {
                    if (data.id) {
                        this.form.viajes = data.viajes;
                    }
                });
        },
    },
};
</script>

<style></style>
