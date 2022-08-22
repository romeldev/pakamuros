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
      <div class="row">
        <div class="col-sm-3">
            <search-nro-cuenta></search-nro-cuenta>
        </div>
        <div class="col-12">
          <v-autocomplete
            dense
            outlined
            hide-details="auto"
            label="Especialista Toma Prueba"
            :readonly="readonly"
            v-model="form.tomo_prueba_id"
            :items="meta.especialistas"
            :error="form.errors.has('tomo_prueba_id')"
            :error-messages="form.errors.get('tomo_prueba_id')"
          ></v-autocomplete>
        </div>
        <div class="col-sm-4">
          <v-autocomplete
            dense
            outlined
            v-model="form.gruposanguineo_id"
            :items="meta.grupos_saguineos"
            label="Grupo Sanguineo"
            hide-details="auto"
            :error="form.errors.has('gruposanguineo_id')"
            :error-messages="form.errors.get('gruposanguineo_id')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-autocomplete>
        </div>
        <div class="col-sm-2">
          <v-text-field
            dense
            outlined
            shaped
            v-model="form.titulacion"
            label="Titulación"
            hide-details="auto"
            :error="form.errors.has('titulacion')"
            :error-messages="form.errors.get('titulacion')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-text-field>
        </div>
        <div class="col-sm-2">
          <v-text-field
            dense
            outlined
            shaped
            v-model="form.score"
            label="Score"
            hide-details="auto"
            :error="form.errors.has('score')"
            :error-messages="form.errors.get('score')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-text-field>
        </div>
        <div class="col-sm-4">
          <v-autocomplete
            dense
            outlined
            v-model="form.fenotipo_id"
            :items="meta.fenotipos"
            label="Fenotipo"
            hide-details="auto"
            :error="form.errors.has('fenotipo_id')"
            :error-messages="form.errors.get('fenotipo_id')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-autocomplete>
        </div>
        <div class="col-sm-2">
          <v-text-field
            dense
            outlined
            shaped
            v-model="form.hemoglobina"
            label="Hemoglobina"
            hide-details="auto"
            :error="form.errors.has('hemoglobina')"
            :error-messages="form.errors.get('hemoglobina')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-text-field>
        </div>
        <div class="col-sm-2">
          <v-text-field
            dense
            outlined
            shaped
            v-model="form.hematocrito"
            label="Hematocrito"
            hide-details="auto"
            :error="form.errors.has('hematocrito')"
            :error-messages="form.errors.get('hematocrito')"
            :readonly="readonly"
            @change="form.isUpdated = true"
          ></v-text-field>
        </div>

        <div class="col-12">
          <v-autocomplete
            dense
            outlined
            hide-details="auto"
            label="Especialista Valida Prueba"
            :readonly="readonly"
            v-model="form.valido_prueba_id"
            :items="meta.especialistas"
            :error="form.errors.has('valido_prueba_id')"
            :error-messages="form.errors.get('valido_prueba_id')"
          ></v-autocomplete>
        </div>
      </div>
    </template>
  </c-resource-form>
</template>
<script>
import SearchNroCuenta from '../../../../../../../../resources/js/components/common/SearchNroCuenta.vue';
//import FormItemExamenesPreDonacion from './FormItemExamenLab.vue';
export default {
  props: { apiResource: { type: String } },
  components: {SearchNroCuenta},
  data: () => ({
    icon: "mdi-clipboard-list",
    title: "SELECCIÓN DEL DONANTE",
    dialog: false,
    dialogWidth: "60rem",
    metaService: "getMetaCRUDDonacion", //si es null no hace request
    meta: [],
    loading: false,
    saving: false,
    item: null,
    action: "create",
    form: new Form({
      id: null,
      atencion_id: null,
      solicitud_id: null,
      tomo_prueba_id: null,
      valido_prueba_id: null,
      gruposanguineo_id: null,
      titulacion: null,
      score: null,
      hemoglobina: null,
      hematocrito: null,
      fenotipo_id: null,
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
  },
};
</script>

<style>
</style>
