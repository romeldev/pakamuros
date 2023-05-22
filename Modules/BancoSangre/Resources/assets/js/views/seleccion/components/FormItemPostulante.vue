<template>
    <v-container>
        <div class="row">
            <div class="p-1 col-12">
                <div class="p-2 row">
                    <div class="p-1 col-sm-4 col-lg-3">
                        <v-text-field dense outlined type="date" :max="form.fechaSolicitud" v-model="form.fechaSolicitud"
                            label="Fecha" hide-details="auto" :error="form.errors.has('fechaSolicitud')"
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
            <div class="p-1 col-12" v-if="req_paciente">
                <v-text-field dense outlined hide-details="auto" v-model="form.pacienteGalenhos" label="Paciente"
                    append-icon="mdi-account-search-outline" clearable clear-icon="mdi-close-circle" :readonly="readonly"
                    @click:append="$refs.don_mdl_pac.openModal()" @click:clear="limpiarPaciente"
                    v-on:keyup.enter="$refs.don_mdl_pac.openModal()"></v-text-field>
            </div>
            <div class="p-1 col-sm-6">
                <div class="p-2 row">
                    <div class="p-1 col-sm-6">
                        <v-select dense outlined :items="meta.tipos_doc" hide-details="auto"
                            v-model="postulante.IdDocIdentidad" label="Tip. Doc"></v-select>
                    </div>
                    <div class="p-1 col-sm-6">
                        <v-text-field dense outlined v-model="postulante.NroDocumento" label="N° Documento" clearable
                            hide-details="auto" v-on:keyup.enter="
                                searchPostulante(
                                    postulante.NroDocumento,
                                    postulante.IdDocIdentidad
                                )
                                " @click:clear="limpiarPostulante" :error="form.errors.has('postulante.NroDocumento')"
                            :error-messages="form.errors.get('postulante.NroDocumento')"></v-text-field>
                    </div>
                    <div class="p-1 col-sm-6">
                        <v-text-field dense outlined v-model="postulante.ApellidoPaterno" label="Apellido Paterno" clearable
                            hide-details="auto" :error="form.errors.has('postulante.ApellidoPaterno')"
                            :error-messages="form.errors.get('postulante.ApellidoPaterno')"></v-text-field>
                    </div>
                    <div class="p-1 col-sm-6">
                        <v-text-field dense outlined v-model="postulante.ApellidoMaterno" label="Apellido Materno" clearable
                            hide-details="auto" :error="form.errors.has('postulante.ApellidoMaterno')"
                            :error-messages="form.errors.get('postulante.ApellidoMaterno')"></v-text-field>
                    </div>
                    <div class="p-1 col-7">
                        <v-text-field dense outlined v-model="postulante.Nombres" label="Nombres" clearable
                            hide-details="auto" :error="form.errors.has('postulante.Nombres')"
                            :error-messages="form.errors.get('postulante.Nombres')"></v-text-field>
                    </div>

                    <div class="p-1 col-5">
                        <v-select dense outlined :items="meta.sexos" v-model="postulante.IdTipoSexo" label="Sexo*"
                            hide-details="auto" :error="form.errors.has('postulante.IdTipoSexo')"
                            :error-messages="form.errors.get('postulante.IdTipoSexo')"></v-select>
                    </div>

                    <div class="p-1 col-sm-4">
                        <v-text-field dense outlined type="date" v-model="postulante.FechaNacimiento"
                            label="Fecha Nacimiento*" hide-details="auto"
                            :error="form.errors.has('postulante.FechaNacimiento')"
                            :error-messages="form.errors.get('postulante.FechaNacimiento')" readonly></v-text-field>
                    </div>
                    <div class="p-1 col-sm-3">
                        <v-text-field dense outlined v-model="form.edad_postulante_anos" label="Edad(Años)*"
                            hide-details="auto" :error="form.errors.has('edad_postulante_anos')"
                            :error-messages="form.errors.get('edad_postulante_anos')" readonly></v-text-field>
                    </div>
                    <div class="p-1 col-sm-5">
                        <v-select dense outlined v-model="postulante.IdEstadoCivil" :items="meta.estados_civil"
                            label="Estado Civil" hide-details="auto" :error="form.errors.has('postulante.IdEstadoCivil')"
                            :error-messages="form.errors.get('postulante.IdEstadoCivil')" :readonly="readonly"
                            @change="postulante.isUpdated = true"></v-select>
                    </div>
                    <div class="p-1 col-sm-6">
                        <v-autocomplete dense outlined v-model="postulante.IdTipoOcupacion" :items="meta.ocupaciones"
                            label="Ocupación" hide-details="auto" :error="form.errors.has('postulante.IdTipoOcupacion')"
                            :error-messages="form.errors.get('postulante.IdTipoOcupacion')" :readonly="readonly"
                            @change="postulante.isUpdated = true"></v-autocomplete>
                    </div>

                    <div class="p-1 col-sm-6">
                        <v-text-field dense outlined v-model="postulante.Telefono" label="Telefono*" hide-details="auto"
                            :error="form.errors.has('postulante.Telefono')"
                            :error-messages="form.errors.get('postulante.Telefono')" :readonly="readonly"
                            @change="postulante.isUpdated = true"></v-text-field>
                    </div>
                    <div class="p-1 col-sm-4">
                        <v-autocomplete dense outlined v-model="postulante.IdEtnia" :items="meta.etnias" label="Etnia"
                            hide-details="auto" :error="form.errors.has('postulante.IdEtnia')"
                            :error-messages="form.errors.get('postulante.IdEtnia')" :readonly="readonly"
                            @change="postulante.isUpdated = true"></v-autocomplete>
                    </div>

                    <div class="p-1 col-sm-12">
                        <v-text-field dense outlined v-model="postulante.Email" label="Correo*" hide-details="auto"
                            :error="form.errors.has('postulante.Email')"
                            :error-messages="form.errors.get('postulante.Email')" :readonly="readonly"
                            @change="postulante.isUpdated = true"></v-text-field>
                    </div>

                    <div class="p-1 col-sm-12">
                        <v-autocomplete :items="meta.paises" v-model="postulante.IdPaisDomicilio" dense outlined
                            label="Pais Domicilio" hide-details="auto"
                            :error="form.errors.has('postulante.IdPaisDomicilio')"
                            :error-messages="form.errors.get('postulante.IdPaisDomicilio')"
                            :readonly="readonly"></v-autocomplete>
                    </div>

                    <div class="p-1 col-sm-12">
                        <v-autocomplete :items="meta.departamentos" v-model="postulante.IdDepartamentoDomicilio" dense
                            outlined label="Departamento" hide-details="auto"
                            :error="form.errors.has('postulante.IdDepartamento')"
                            :error-messages="form.errors.get('postulante.IdDepartamento')"
                            :readonly="readonly"></v-autocomplete>
                    </div>

                    <div class="p-1 col-sm-12">
                        <v-autocomplete :items="meta.provincias" v-model="postulante.IdProvinciaDomicilio" dense outlined
                            label="Provincia" hide-details="auto" :error="form.errors.has('postulante.IdProvincia')"
                            :error-messages="form.errors.get('postulante.IdProvincia')"
                            :readonly="readonly"></v-autocomplete>
                    </div>

                    <div class="p-1 col-sm-12">
                        <v-autocomplete :items="meta.distritos" v-model="postulante.IdDistritoDomicilio" dense outlined
                            label="Distrito" hide-details="auto" :error="form.errors.has('postulante.IdDistrito')"
                            :error-messages="form.errors.get('postulante.IdDistrito')"
                            :readonly="readonly"></v-autocomplete>
                    </div>
                    <div class="p-1 col-sm-12">
                        <v-autocomplete :items="meta.centrosPoblados" v-model="postulante.IdCentroPobladoDomicilio" dense
                            outlined label="Centro Poblado" hide-details="auto"
                            :error="form.errors.has('postulante.IdCentroPobladoDomicilio')"
                            :error-messages="form.errors.get('postulante.IdCentroPobladoDomicilio')"
                            :readonly="readonly"></v-autocomplete>
                    </div>
                    <div class="p-1 col-sm-12">
                        <v-text-field v-model="postulante.DireccionDomicilio" dense outlined label="Dirección domicilio"
                            hide-details="auto" :error="form.errors.has('postulante.DireccionDomicilio')"
                            :error-messages="form.errors.get('postulante.DireccionDomicilio')"
                            :readonly="readonly"></v-text-field>
                    </div>
                </div>
            </div>
            <div class="p-1 col-sm-6">
                <div class="p-2 row">
                    <!-- printers -->
                    <div class="p-1 col-12">
                        <viajesform @add="form.viajes.push($event)"></viajesform>
                        <v-data-table dense :headers="tableHeaders" :items="form.viajes" class="elevation-1" disable-sort
                            disable-pagination disable-filtering hide-default-footer>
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
    </v-container>
</template>
<script>
import viajesform from "./ViajeForm.vue";
export default {
    props: {
        apiResource: { type: String },
    },
    components: { viajesform },
    data: () => ({
        tabId: 0,
        metaService: "getMetaCRUDDonacion", //si es null no hace request
        meta: [],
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
            tipodonante_id: null,
            calificadonante_id: null,
            id_pacienteGalenhos: null,
            pacienteGalenhos: null,
            viajes: [],
            otros: null,
        }),
        postulante: new Form({
            id: null,
            Email: null,
            ApellidoPaterno: null,
            ApellidoMaterno: null,
            Nombres: null,
            FechaNacimiento: null,
            IdDocIdentidad: 1,
            NroDocumento: null,
            Telefono: null,
            IdTipoSexo: null,
            IdProcedencia: null,
            IdGradoInstruccion: null,
            IdEstadoCivil: null,
            IdTipoOcupacion: null,
            IdPaisDomicilio: null,
            IdDepartamentoDomicilio: null,
            IdProvinciaDomicilio: null,
            IdDistritoDomicilio: null,
            IdCentroPobladoDomicilio: null,
            DireccionDomicilio: null,
            IdEtnia: null,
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
        req_paciente() {
            if (this.meta.tipos_donante && this.form.tipodonante_id) {
                let tip = this.meta.tipos_donante.find(
                    (item) => item.value == this.form.tipodonante_id
                );
                return tip.req_paciente;
            }
            return false;
        },
    },
    watch: {
        "postulante.IdPaisDomicilio": function (newVal) {
            if (newVal != 166) {
                this.postulante.IdDepartamentoDomicilio = null;
                this.postulante.IdProvinciaDomicilio = null;
                this.postulante.IdDistritoDomicilio = null;
            }
        },
        "postulante.IdDepartamentoDomicilio": function (newVal) {
            this.getProvincias(newVal);
        },
        "postulante.IdProvinciaDomicilio": function (newVal) {
            this.getDistritos(newVal);
        },
        "postulante.IdDistritoDomicilio": function (newVal) {
            this.getCentrosPoblados(newVal);
        },
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        cleanForm() {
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
                this.cargarDonante(this.item.postulante);
                if (this.item.paciente) {
                    this.cargarPaciente(this.item.paciente);
                }
                this.form.innerAssignForm(this.item);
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
            let success = false;
            try {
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
                    this.form.clear();
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                    this.form.clear();
                }

                this.$emit("submited", data);
                success = true;
                //this.cleanForm();
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            } finally {
                this.saving = false;
            }
            return success;
        },
        cargarPaciente(data) {
            this.form.id_pacienteGalenhos = data.IdPaciente;
            this.form.pacienteGalenhos = data.ApellidosNombres;
        },
        cargarDonante(data) {
            this.postulante.fillForce(data);
            this.form.edad_postulante_anos = data.Edad;
            this.getPostulante(data.id);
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
        limpiarPaciente() {
            this.form.id_pacienteGalenhos = null;
            this.form.pacienteGalenhos = null;
        },
        getPostulante(postulanteId) {
            if (!postulanteId) return;
            axios
                .get(
                    `/bancosangre/donacion/postulante/by_postulante_id/${postulanteId}`
                )
                .then(({ data }) => {
                    if (data.id) {
                        this.form.viajes = data.viajes;
                    }
                });
        },
        searchPostulante(nroDoc, tipoDoc) {
            if (!nroDoc) return;
            this.limpiarPostulante();
            this.postulante.NroDocumento = nroDoc;
            this.postulante.IdDocIdentidad = tipoDoc;
            axios
                .get(`/bancosangre/common`, {
                    params: {
                        service: "postulanteByNroDoc",
                        nroDoc: nroDoc,
                        tipoDoc: tipoDoc,
                    },
                })
                .then(({ data }) => {
                    if (data.error) {
                        Toast.fire({
                            icon: "warning",
                            title: data.error,
                        });
                    } else {
                        Toast.fire({
                            icon: "success",
                            title: "Postulante encontrado",
                        });
                        this.cargarDonante(data);
                    }
                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });
                });
        },
        async getProvincias(IdDepartamento) {
            if (!IdDepartamento) return;
            const params = {
                service: "getProvincias",
                IdDepartamento: IdDepartamento,
            };
            axios.get(`/common`, { params }).then(({ data }) => {
                this.meta.provincias = data;
            });
        },
        async getDistritos(IdProvincia) {
            if (!IdProvincia) return;
            const params = {
                service: "getDistritos",
                IdProvincia: IdProvincia,
            };
            axios.get(`/common`, { params }).then(({ data }) => {
                this.meta.distritos = data;
            });
        },
        async getCentrosPoblados(IdDistrito) {
            if (!IdDistrito) return;
            const params = {
                service: "getCentrosPoblados",
                IdDistrito: IdDistrito,
            };
            axios.get(`/common`, { params }).then(({ data }) => {
                this.meta.centrosPoblados = data;
            });
        },
    },
};
</script>

<style></style>
