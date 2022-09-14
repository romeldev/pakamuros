<template>
  <c-resource-form
    :icon="icon"
    :title="title"
    :dialogWidth="dialogWidth"
    :loading="loading"
    :saving="saving"
    :dialog="dialog"
    :action="action"
    @click-close="closeForm()"
    @click-submit="submit"
  >
    <template v-slot:titleappend> </template>
    <template v-slot:body>
      <v-row>
        <v-col cols="6">
          <v-autocomplete
            clearable
            v-model="condiciones"
            :items="meta.condiciones"
            label="Condición"
          ></v-autocomplete>
        </v-col>
        <v-col>
          <v-select v-model="tipo" :items="tipos" label="Tipo"></v-select>
        </v-col>
        <v-col cols="12">
            <odontograma :dientes="meta.odontograma" :tipo="tipo"></odontograma>
        </v-col>
      </v-row>
    </template>
  </c-resource-form>
</template>
<script>
import Odontograma from "./Odontograma.vue";
export default {
  props: { apiResource: { type: String } },
  components: { Odontograma },
  data: () => ({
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
    tipo: "adulto",
    form: new Form({
      id: null,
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
  created() {
    this.getMeta();
  },
  methods: {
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
    removeItem(index) {
      this.form.diagnosticos.splice(index, 1);
    },
  },
};
</script>

<style scoped>
</style>
