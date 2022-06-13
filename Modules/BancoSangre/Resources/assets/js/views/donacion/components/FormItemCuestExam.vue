<template>
  <v-container>
    <table width="100%">
      <tbody>
        <tr
          v-for="(row, index) in form.respuestasExaminador"
          :key="index"
          v-if="showQuestionBySex(row.tipo_sexo_id)"
        >
          <table width="100%">
            <tr v-if="row.title">
              <td colspan="2" class="border-bottom border-top">
                <b> {{ row.title }} </b>
              </td>
            </tr>
            <tr>
              <td>
                {{ row.pregunta }}
                <template v-if="row.tiene_repregunta && row.respuesta">
                  <b>{{ row.repregunta }}</b>
                </template>
              </td>
              <template v-if="row.type == 'boolean'">
                <td width="10%">
                  <input
                    @change="updatedResp(index)"
                    type="radio"
                    v-model="row.respuesta"
                    :value="true"
                  />SI
                  <input
                    @change="updatedResp(index)"
                    type="radio"
                    v-model="row.respuesta"
                    :value="false"
                  />NO
                </td>
              </template>
              <template v-if="row.type == 'date'">
                <td width="10%">
                  <input
                    type="date"
                    v-model="row.respuesta"
                    @change="updatedResp(index)"
                  />
                </td>
              </template>
              <template v-if="row.type == 'number'">
                <td width="10%">
                  <v-text-field
                    dense
                    hide-details
                    type="number"
                    v-model="row.respuesta"
                    @change="updatedResp(index)"
                  ></v-text-field>
                </td>
              </template>
            </tr>
            <template v-if="row.tiene_repregunta && row.respuesta">
              <tr>
                <td colspan="2">
                  <form-repregunta
                    :pregunta="row.pregunta"
                    :repregunta="row.repregunta"
                    :respuestas.sync="row.respuestasRePregunta"
                    @updated="updatedResp(index)"
                  ></form-repregunta>
                  {{
                    row.respuestasRePregunta
                      .map(function (item) {
                        return item["respuesta"];
                      })
                      .toString()
                  }}
                </td>
              </tr>
            </template>
          </table>
        </tr>
      </tbody>
    </table>
  </v-container>
</template>

<script>
import FormRepregunta from "./FormRepregunta.vue";
export default {
  components: { FormRepregunta },
  props: {
    apiResource: { type: String },
  },
  data: () => ({
    tabId: 1,
    metaService: "getMetaCRUDProtocoloSeleccion", //si es null no hace request
    meta: [],
    saving: false,
    item: {
      id: null,
      solicitud_id: null,
      respuestasExaminador: [],
    },
    paciente: {
      IdTipoSexo: null,
    },
    action: "create",
    form: new Form({
      id: null,
      solicitud_id: null,
      respuestasExaminador: [],
    }),
  }),
  computed: {
    readonly() {
      return this.action === "delete" || this.action === "show";
    },
  },
  methods: {
    updatedResp(val) {
      this.form.respuestasExaminador[val].updated = true;
    },
    cleanForm() {
      this.form.clear();
      this.form.reset();
      this.item.respuestasExaminador = this.meta.preguntas;
    },
    async openForm(data) {
      this.form.clear();
      this.form.reset();
      await this.getMeta();
      this.action = data.action;
      if (data.item) {
        this.paciente = data.item.postulante.paciente;
        if (data.item.respuestasExaminador.length == 0) {
          this.item.solicitud_id = data.item.id;
          this.item.respuestasExaminador = this.meta.preguntas;
        } else {
          this.item.id = data.item.id;
          this.item.respuestasExaminador = data.item.respuestasExaminador;
        }
        this.form.fill(this.item);
      }
    },
    async getMeta() {
      if (!this.metaService) return;
      if (this.meta.length != 0) return;
      try {
        const params = { service: this.metaService };
        const { data } = await this.form.get(`/bancosangre/common`, { params });
        this.meta = data;
        this.item.respuestasExaminador = data.preguntas;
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

        console.log("pass");
        /*if (this.form.respuestasExaminador.length == 0) {
          console.log("pass");
          this.form.respuestasExaminador = this.meta.preguntas;
        }*/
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

        this.$emit("submited", data);
        success = true;
        /*if (this.action !== "edit") {
          this.cleanForm();
        }*/
      } catch (error) {
        if (
          !error.response ||
          (error.response && error.response.status !== 422)
        ) {
          this.$store.dispatch("SWAL_MESSAGE", {
            message: error.response.data.message,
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
    showQuestionBySex(tipoSexoId) {
      if (tipoSexoId) {
        return tipoSexoId == this.paciente.IdTipoSexo;
      } else {
        return true;
      }
    },
  },
};
</script>

<style scoped>
td {
  color: black;
  font-family: Helvetica, Arial, sans-serif;
}
</style>
