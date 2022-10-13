<template>
  <CResourceForm
    dialogWidth="50rem"
    :icon="icon"
    :title="title"
    :loading="loading"
    :saving="saving"
    :showReqMssg="false"
    :dialog="dialog"
    :action="action"
    @click-close="closeForm()"
    @click-submit="submit"
  >
    <template v-slot:body>
      <div class="row">
        <div class="col-md-2">
          <v-text-field
            dense
            outlined
            hide-details="auto"
            label="Edad"
            v-model="form.edad"
            :error="form.errors.has('edad')"
            :error-messages="form.errors.get('edad')"
          ></v-text-field>
        </div>
        <div class="col-md-2">
          <v-text-field
            dense
            outlined
            hide-details="auto"
            label="Peso (Kgrs)"
            v-model="form.peso"
            :error="form.errors.has('peso')"
            :error-messages="form.errors.get('peso')"
          ></v-text-field>
        </div>
        <div class="col-md-2">
          <v-text-field
            dense
            outlined
            hide-details="auto"
            label="Talla (Mt.)"
            v-model="form.talla"
            :error="form.errors.has('talla')"
            :error-messages="form.errors.get('talla')"
          ></v-text-field>
        </div>
        <div class="col-md-3">
          <v-text-field
            dense
            outlined
            shaped
            hide-details="auto"
            label="Pres. Artterial"
            v-model="form.presion_arterial"
            :error="form.errors.has('presion_arterial')"
            :error-messages="form.errors.get('presion_arterial')"
          ></v-text-field>
        </div>
        <div class="col-md-3">
          <v-text-field
            dense
            outlined
            hide-details="auto"
            label="Temperatura"
            v-model="form.temperatura"
            :error="form.errors.has('temperatura')"
            :error-messages="form.errors.get('temperatura')"
          ></v-text-field>
        </div>
      </div>
    </template>
  </CResourceForm>
</template>
<script>
export default {
  name: "OdontoTratamientosForm",
  data: () => ({
    icon: "mdi-tooth",
    title: "FICHA DE TRATAMIENTO",
    dialog: false,
    loading: false,
    saving: false,
    metaService: "getMetaCRUDOdonto", //si es null no hace request
    meta: [],
    action: "create",
    form: new Form({
        edad: null,
        peso: null,
        talla: null,
        temperatura: null,
        presion_arterial: null,
    }),
  }),
  methods: {
    closeForm() {
      this.dialog = false;
    },
    async openForm(data) {
      this.form.clear();
      this.form.reset();
      this.action = data.action;
      this.dialog = true;
      if (data.item) {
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
        await this.exportDientes(this.form.dientesIniciales);
        await this.exportDientes(this.form.dientesActuales);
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
  },
};
</script>

<style>
</style>
