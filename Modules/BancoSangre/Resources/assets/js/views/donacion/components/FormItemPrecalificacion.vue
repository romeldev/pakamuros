<template>
  <v-container>
    <div class="row">
      <div class="col-12">
        <div class="form-check form-check-inline">
          <input
            class="form-check-input"
            type="checkbox"
            id="inlineCheckbox1"
            value="option1"
          />
          <label class="form-check-label" for="inlineCheckbox1">APTO</label>
        </div>
        <div class="form-check form-check-inline">
          <input
            class="form-check-input"
            type="checkbox"
            id="inlineCheckbox1"
            value="option1"
          />
          <label class="form-check-label" for="inlineCheckbox1">NO APTO TEMPORAL</label>
        </div>
        <div class="form-check form-check-inline">
          <input
            class="form-check-input"
            type="checkbox"
            id="inlineCheckbox1"
            value="option1"
          />
          <label class="form-check-label" for="inlineCheckbox1">NO APTO PERMANENTEMENTE</label>
        </div>
      </div>
    </div>
  </v-container>
</template>

<script>
export default {
  props: {
    apiResource: { type: String },
  },
  data: () => ({
    tabId: 1,
    metaService: "getMetaCRUDExamenFisico", //si es null no hace request
    meta: [],
    saving: false,
    item: null,
    action: "create",
    form: new Form({
      id: null,
      solicitud_id: null,
      especialista_id: null,
      peso: null,
      talla: null,
      presion: null,
      frec_cardiaca: null,
      temperatura: null,
      acces_venoso_id: null,
      estadoexamenfisico_id: null,
      observacion: null,
    }),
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
    cleanForm() {
      this.form.clear();
      this.form.reset();
    },
    async openForm(data) {
      this.form.clear();
      this.form.reset();
      this.action = data.action;
      if (data.item) {
        this.item = data.item.examenFisico;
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
        }
        if (this.action === "edit") {
          Toastr.success("registro actualizado!");
        }
        if (this.action === "delete") {
          Toastr.success("registro eliminado!");
        }

        this.$emit("submited");
        success = true;
        if (this.action !== "edit") {
          this.cleanForm();
        }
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
  },
};
</script>

<style>
</style>
