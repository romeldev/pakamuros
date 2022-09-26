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
        <v-tab>EXAMEN FISICO</v-tab>
        <v-tab>CUESTIONARIO</v-tab>
        <v-tab>PRECALIFICACION</v-tab>
      </v-tabs>
    </template>
    <template v-slot:body>
      <v-tabs-items v-model="tab">
        <v-tab-item>DATOS PERSONALES</v-tab-item>
        <v-tab-item>
          <div class="row">
            <div class="col-md-6 text-center">
              <span>ODONTOGRAMA INICIAL</span>
              <odontograma
                :dientes="form.dientesIniciales"
                @updated="updateDientesIniciales"
              ></odontograma>
            </div>
            <div class="col-md-6 text-center">
              <span>ODONTOGRAMA ACTUAL</span>
              <odontograma
                :dientes="form.dientes"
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
    item: null,
    action: "create",
    condiciones: null,
    tipo: "ambos",
    form: new Form({
      id: null,
      dientesIniciales: new Object(),
      dientes: new Object(),
      atencion_id: null,
      paciente_id: null,
      especialista_id: null,
      servicio_id: null,
      tipo_edad_id: null,
      edad: null,
      edad_text: null,
      fecha_hospitalizacion: null,
      hora_hospitalizacion: null,
      fecha_estimada_qx: null,
      apoderado: null,
      telefono_apoderado: null,
      cama: null,
      diagnosticos: [],
      observacion: null,
    }),
    paciente: new Form({
      IdPaciente: null,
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
  async created() {
    // this.getMeta();
    this.form.dientesIniciales = await this.loadOdontograma();
    this.form.dientes = await this.loadOdontograma();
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
      console.log("data");
      this.form.clear();
      this.form.reset();
      await this.getMeta();
      this.action = data.action;
      this.dialog = true;
      this.form.dientes = await this.loadOdontograma();
      console.log(this.form.dientes);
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
        this.setOdontograma(data.odontograma);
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
      this.form.dientes = await this.update({
        odontograma: this.form.dientes,
        diente: diente,
      });
    },
    async updateDientesIniciales(diente) {
      this.form.dientesIniciales = await this.update({
        odontograma: this.form.dientesIniciales,
        diente: diente,
      });
    },
    removeItem(index) {
      this.form.diagnosticos.splice(index, 1);
    },
  },
};
</script>

<style scoped>
</style>
