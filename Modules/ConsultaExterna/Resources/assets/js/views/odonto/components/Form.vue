<template>
  <CResourceForm
    :icon="icon"
    :title="title"
    :dialogWidth="dialogWidth"
    fullscreen
    :loading="loading"
    :saving="saving"
    :showReqMssg="false"
    :dialog="dialog"
    :action="action"
    @click-close="closeForm()"
    @click-submit="submit"
    ><template v-slot:titleappend>
      <v-tabs
        v-model="tab"
        dense
        next-icon="mdi-arrow-right-bold-box-outline"
        prev-icon="mdi-arrow-left-bold-box-outline"
        show-arrows
      >
        <v-tab>DATOS PERSONALES</v-tab>
        <v-tab>ODONTOGRAMA</v-tab>
      </v-tabs>
    </template>
    <template v-slot:body>
      <v-tabs-items v-model="tab">
        <v-tab-item>
          <v-card-text>
            <div class="row">
              <div class="col-sm-3">
                <SearchNroCuenta
                  :error="form.errors.has('atencion_id')"
                  :errorMessages="form.errors.get('atencion_id')"
                  ref="nroCuentaRef"
                  @selected="cargaSearchNroCuenta($event)"
                  @cleared="cleared"
                ></SearchNroCuenta>
              </div>
              <div class="col-sm-6">
                <v-text-field
                  dense
                  outlined
                  hide-details="auto"
                  label="APELLIDOS Y NOMBRES (PACIENTE)"
                  v-model="paciente.ApellidosNombres"
                  readonly
                  :error="form.errors.has('tomo_prueba_id')"
                  :error-messages="form.errors.get('tomo_prueba_id')"
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-text-field
                  dense
                  outlined
                  readonly
                  hide-details="auto"
                  label="EDAD"
                  v-model="form.edad_text"
                  :error="form.errors.has('edad')"
                  :error-messages="form.errors.get('edad')"
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-text-field
                  dense
                  outlined
                  type="date"
                  hide-details="auto"
                  label="FechaNacimiento"
                  v-model="paciente.FechaNacimientoText"
                  readonly
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-text-field
                  dense
                  outlined
                  hide-details="auto"
                  :label="paciente.tipoDocIdentidad"
                  v-model="paciente.NroDocumento"
                  readonly
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-text-field
                  dense
                  outlined
                  hide-details="auto"
                  label="N° HC"
                  v-model="paciente.NroHistoriaClinica"
                  readonly
                  :error="form.errors.has('NroHistoriaClinica')"
                  :error-messages="form.errors.get('NroHistoriaClinica')"
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-text-field
                  dense
                  outlined
                  hide-details="auto"
                  label="Telefono"
                  v-model="paciente.Telefono"
                  readonly
                  :error="form.errors.has('Telefono')"
                  :error-messages="form.errors.get('Telefono')"
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-select
                  dense
                  outlined
                  hide-details="auto"
                  label="Etapa Vida"
                  :items="meta['etapas_vida']"
                  v-model="form.etapa_vida_id"
                  :error="form.errors.has('etapa_vida_id')"
                  :error-messages="form.errors.get('etapa_vida_id')"
                ></v-select>
              </div>
              <div class="col-sm-3" v-if="esGestante">
                <v-text-field
                  dense
                  outlined
                  type="date"
                  hide-details="auto"
                  label="Fecha Est. Parto"
                  v-model="paciente.fecha_estimada_parto"
                ></v-text-field>
              </div>
              <div class="col-sm-3" v-if="esGestante">
                <v-text-field
                  dense
                  outlined
                  type="number"
                  hide-details="auto"
                  label="CPN(N°)"
                  v-model="paciente.cpn"
                  readonly
                ></v-text-field>
              </div>
              <div class="col-sm-3" v-if="esGestante">
                <v-text-field
                  dense
                  outlined
                  hide-details="auto"
                  label="Edad Gestacional"
                  v-model="paciente.edad_gestacional"
                  readonly
                ></v-text-field>
              </div>
              <div class="col-sm-3">
                <v-autocomplete
                  dense
                  outlined
                  :items="meta['especialistas']"
                  hide-details="auto"
                  label="Cirujano Dentista"
                  v-model="paciente.especialista_id"
                ></v-autocomplete>
              </div>
            </div>
          </v-card-text>
        </v-tab-item>
        <v-tab-item>
          <div class="row">
            <div class="col-md-6 text-center">
              <span>ODONTOGRAMA INICIAL</span>
              <odontograma
                :newDientes="form.newdientesIniciales"
                @updated="updateDientesIniciales"
              ></odontograma>
            </div>
            <div class="col-md-6 text-center">
              <span>ODONTOGRAMA ACTUAL</span>
              <odontograma
                :newDientes="form.newdientes"
                @updated="updateDientes"
              ></odontograma>
            </div>
          </div>
        </v-tab-item>
      </v-tabs-items>
    </template>
  </CResourceForm>
</template>
<script>
import Odontograma from "./Odontograma.vue";
import { mapMutations, mapActions } from "vuex";
export default {
  props: { apiResource: { type: String } },
  components: { Odontograma },
  data: () => ({
    tab: 0,
    icon: "mdi-clipboard-list",
    title: "FICHA DE EVALUACIÓN ODONTOLOGICA",
    dialog: true,
    dialogWidth: "50rem",
    metaService: "getMetaCRUDOdonto", //si es null no hace request
    meta: [],
    tipos: ["adulto", "infante", "ambos"],
    loading: false,
    saving: false,
    esGestante: false,
    item: null,
    action: "create",
    condiciones: null,
    tipo: "ambos",
    form: new Form({
      id: null,
      newdientesIniciales: new Array(),
      newdientes: new Array(),
      atencion_id: null,
      paciente_id: null,
      paciente_hc: null,
      especialista_id: null,
      etapa_vida_id: null,
      fecha_estimada_parto: null,
      cpn: null,
      edad_gestacional: null,
    }),
    paciente: new Form({
      IdPaciente: null,
      FechaNacimientoText: null,
      NroHistoriaClinica: null,
      Telefono: null,
      ApellidosNombres: null,
      tipoDocIdentidad: null,
      NroDocumento: null,
      DireccionDomicilio: null,
      Edad: null,
      TipoEdad: null,
    }),
    atencion: new Form({
      IdAtencion: null,
      FechaAtencion: null,
      NroAtencion: null,
      IdPaciente: null,
      ApellidosNombres: null,
    }),
    RespHeaders: [
      { text: "CIE10", value: "CodigoCIE10", sortable: false },
      { text: "Nombre", value: "Descripcion", sortable: false },
      { text: "", value: "actions", sortable: false, width: "5rem" },
    ],
  }),
  computed: {
    readonly() {
      return this.action === "delete" || this.action === "show";
    },
  },
  watch: {
    "form.etapa_vida_id": function (val) {
      this.esGestante = val == 5;
      this.form.fecha_estimada_parto = null;
      this.form.cpn = null;
      this.form.edad_gestacional = null;
    },
  },
  async created() {
    await this.loadOdontograma();
    this.getMeta();
  },
  methods: {
    ...mapActions({
      loadOdontograma: "odontoMod/LOAD_ODONTOGRAMA",
      update: "odontoMod/PROCESS_CONDICIONES_DIENTE",
    }),
    ...mapMutations({
      setOdontograma: "odontoMod/SET_ODONTOGRAMA",
    }),
    cleanForm() {
      this.form.clear();
      this.form.reset();
    },
    async openForm(data) {
      this.form.clear();
      this.form.reset();
      await this.getMeta();
      this.action = data.action;
      this.dialog = true;
      this.form.dientes = await this.loadOdontograma();
      if (data.item) {
        this.item = data.item.examenPreDonacion;
        this.form.innerAssignForm(this.item);
      }
    },
    async getMeta() {
      if (!this.metaService) return;
      if (this.meta.length != 0) return;
      try {
        const params = { service: this.metaService };
        const { data } = await this.form.get(`/ce/common`, {
          params,
        });
        this.meta = data;
        //this.setOdontograma(data.odontograma);
      } catch (error) {
        this.$toast(params.service, "danger");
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
        const { data } = await this.form.req(
          `/${this.apiResource}`,
          this.action
        );

        if (this.action === "create") {
          Toastr.success("registro creado!");
          this.form.clear();
          this.cleanForm();
        }
        if (this.action === "edit") {
          Toastr.success("registro actualizado!");
        }
        if (this.action === "delete") {
          Toastr.success("registro eliminado!");
          this.form.clear();
          this.cleanForm();
        }

        this.$emit("submited", data);
        success = true;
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
      return success;
    },
    closeForm() {
      this.dialog = false;
      this.cleanForm();
    },
    async updateDientes(diente) {
      let index = this.form.newdientes.findIndex((x) => x.id === diente.id);
      let newdientes = new Array(...this.form.newdientes);
      if (index !== -1) {
        newdientes[index] = diente;
      } else {
        newdientes.push(diente);
      }
      this.form.newdientes = newdientes;
    },
    async updateDientesIniciales(diente) {
      let index = this.form.newdientesIniciales.findIndex(
        (x) => x.id === diente.id
      );
      let newdientesIniciales = new Array(...this.form.newdientesIniciales);
      if (index !== -1) {
        newdientesIniciales[index] = diente;
      } else {
        newdientesIniciales.push(diente);
      }
      this.form.newdientesIniciales = newdientesIniciales;
    },
    removeItem(index) {
      this.form.diagnosticos.splice(index, 1);
    },
    cargaSearchNroCuenta(data) {
      this.paciente.innerAssignForm(data.paciente);
      //this.atencion.innerAssignForm(data.atencion);
      this.form.servicio_id = data.atencion.IdServicioIngreso;
      this.form.atencion_id = data.atencion.IdAtencion;
      this.form.tipo_edad_id = data.paciente.IdTipoEdad;
      this.form.edad = data.paciente.Edad;
      this.form.edad_text = this.paciente.Edad + " " + this.paciente.TipoEdad;
      this.form.paciente_id = data.paciente.IdPaciente;
    },
    cleared() {
      this.form.clear();
      this.form.reset();
      this.paciente.clear();
      this.paciente.reset();
    },
  },
};
</script>

<style scoped>
</style>
