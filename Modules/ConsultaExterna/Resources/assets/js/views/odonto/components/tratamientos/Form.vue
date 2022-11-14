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
            readonly
            v-model="form.edad_text"
            :error="form.errors.has('edad')"
            :error-messages="form.errors.get('edad')"
          ></v-text-field>
        </div>
        <div class="col-sm-2">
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
        <div class="col-sm-2">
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
        <div class="col-sm-3">
          <v-text-field
            dense
            outlined
            shaped
            hide-details="auto"
            label="P.A."
            v-model="form.presion_arterial"
            :error="form.errors.has('presion_arterial')"
            :error-messages="form.errors.get('presion_arterial')"
          ></v-text-field>
        </div>
        <div class="col-sm-3">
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
        <div class="col-12">
          <v-text-field
            dense
            outlined
            hide-details="auto"
            label="Motivo Atención"
            v-model="form.motivo_atencion"
            :error="form.errors.has('motivo_atencion')"
            :error-messages="form.errors.get('motivo_atencion')"
          ></v-text-field>
        </div>
        <div class="col-6">
          <search-diagnostico
            @selected="cargaDiagnostico($event)"
          ></search-diagnostico>
        </div>
        <div class="col-12">
          <c-slim-data-table
            :respHeaders.sync="RespHeaders"
            :items="form.diagnosticos"
          >
            <template slot="clasificacion" slot-scope="{ item, index }">
              <v-select
                :items="meta['subclasificacionDiagnostico']"
                v-model="item.clasificacion_id"
                :error="
                  form.errors.has(`diagnosticos.${index}.clasificacion_id`)
                "
                :label="isNull(item.clasificacion_id) ? 'seleccione' : null"
                dense
                hide-details
              ></v-select>
            </template>
          </c-slim-data-table>
        </div>
        <div v-if="form.errors.has('diagnosticos')" class="col-12">
          <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
        </div>
        <div class="col-6">
          <search-tratamiento
            @selected="cargaTratamiento($event)"
          ></search-tratamiento>
        </div>
        <div class="col-12">
          <c-slim-data-table
            :respHeaders.sync="RespHeaderTratamientos"
            :items="form.tratamientos"
          >
            <template slot="diagnostico" slot-scope="{ item, index }">
              <v-select
                :items="form.diagnosticos"
                item-text="CodigoCIE10"
                item-value="diagnostico_id"
                v-model="item.diagnostico_id"
                :error="
                  form.errors.has(`tratamientos.${index}.diagnostico_id`)
                "
                :label="isNull(item.diagnostico_id) ? 'seleccione' : null"
                dense
                hide-details
              ></v-select>
            </template>
          </c-slim-data-table>
        </div>
        <div v-if="form.errors.has('tratamientos')" class="col-12">
          <span class="red--text">*{{ form.errors.get("tratamientos") }}</span>
        </div>
        <div class="col-12">
          <div class="row">
            <div class="col-auto">
              <v-autocomplete
                v-model="condicion"
                :items="condiciones"
                label="Condicion"
                hide-details
                dense
                clearable
                outlined
              ></v-autocomplete>
            </div>
            <div class="col-auto" v-if="tieneEstado">
              <div class="form-check">
                <input
                  id="flexCheckChecked"
                  class="form-check-input"
                  type="checkbox"
                  checked
                  v-model="estado"
                />
                <label class="form-check-label" for="flexCheckChecked">
                  <strong for="flexCheckChecked">
                    {{ estado ? "BUEN ESTADO" : "MAL ESTADO" }}
                  </strong>
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <Odontograma
            ref="odontogramaRef"
            :newDientes="form.dientes"
            :openModal="dienteModal"
            @updated="updateDientes"
            @dienteSelected="dienteSelected"
          ></Odontograma>
        </div>
      </div>
    </template>
  </CResourceForm>
</template>
<script>
import Odontograma from "../Odontograma";
import { mapActions, mapState } from "vuex";
export default {
  name: "OdontoTratamientosForm",
  props: {
    evaluacionId: {
      type: Number,
      required: false,
    },
  },
  components: {
    Odontograma,
  },
  data: () => ({
    apiResource: "ce/atencion/odonto/tratamiento",
    icon: "mdi-tooth",
    title: "FICHA DE TRATAMIENTO",
    dialog: false,
    loading: false,
    saving: false,
    metaService: "getMetaCRUDOdonto", //si es null no hace request
    meta: [],
    condicion: null,
    estado: true,
    dienteModal: true,
    action: "create",
    form: new Form({
      id: null,
      evaluacion_id: null,
      edad: null,
      tipo_edad_id: null,
      edad_text: null,
      peso: null,
      talla: null,
      temperatura: null,
      presion_arterial: null,
      motivo_atencion: null,
      diagnosticos: [],
      tratamientos: [],
      dientes: [],
    }),
    RespHeaders: [
      { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "5rem" },
      { text: "Nombre", value: "Descripcion", sortable: false },
      {
        text: "Clasificación",
        value: "clasificacion",
        sortable: false,
        width: "10rem",
      },
      { text: "", value: "actions", sortable: false, width: "5rem" },
    ],
    RespHeaderTratamientos: [
      { text: "CIE10", value: "diagnostico", sortable: false, width: "10rem" },
      { text: "Codigo", value: "Codigo", sortable: false, width: "5rem" },
      { text: "Nombre", value: "Nombre", sortable: false },
      { text: "", value: "actions", sortable: false, width: "5rem" },
    ],
  }),
  computed: {
    ...mapState({
      condicionesRaw: (state) => state.ceStore.odonto.condiciones,
      secciones: (state) => state.ceStore.odonto.secciones,
    }),
    apiResourceWithId() {
      return `${this.apiResource}/${this.evaluacionId}`;
    },
    condiciones() {
      return this.condicionesRaw.filter((c) => c.no_seccion || c.header);
    },
    tieneEstado() {
      if (this.condiciones) {
        let condicion = this.condiciones.find(
          (item) => item.value === this.condicion
        );
        if (condicion) {
          return condicion.tiene_estado;
        }
      }
      return false;
    },
  },
  watch: {
    condicion(val) {
      this.dienteModal = val == null;
    },
  },
  created(){
    this.getMeta();
  },
  methods: {
    ...mapActions({
      update: "ceStore/odonto/PROCESS_CONDICIONES_DIENTE",
      exportDientes: "ceStore/odonto/EXPORT_DIENTES",
      processDientesRaw: "ceStore/odonto/PROCESS_DIENTES_RAW",
      insertCondicion: "ceStore/odonto/INSERT_CONDICION_DIENTE",
    }),
    closeForm() {
      this.dialog = false;
    },
    async openForm(data) {
      this.form.clear();
      this.form.reset();
      this.action = data.action;
      this.form.evaluacion_id = this.evaluacionId;
      let edad = data.paciente.Edad;
      this.form.edad_text = `${edad.Edad} ${edad.TipoEdad}`;
      this.form.edad = edad.Edad;
      this.form.tipo_edad_id = edad.IdTipoEdad;
      this.dialog = true;
      if (data.item) {
      } else {
        this.getLastTratamiento();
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
        await this.exportDientes(this.form.dientes);
        const { data } = await this.form.req(
          `/${this.apiResourceWithId}`,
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
        Toastr.error(params.service);
      }
    },
    async getLastTratamiento() {
      if (!this.evaluacionId) return;
      try {
        const { data } = await axios.post(`/${this.apiResourceWithId}/last`);
        let dientes = Object.values(data);
        dientes = await this.processDientesRaw(dientes);
        this.form.dientes = new Array(...dientes);
      } catch (error) {
        Toastr.error("getEvaluacionCRUD");
      }
    },
    cargaDiagnostico(data) {
      let temp = {
        clasificacion_id: null,
        diagnostico_id: data.IdDiagnostico,
        CodigoCIE10: data.CodigoCIE10,
        Descripcion: data.Descripcion,
      };
      this.form.diagnosticos.push(temp);
    },
    cargaTratamiento(data) {
      let temp = {
        diagnostico_id: null,
        factcattratamiento_id: data.IdProducto,
        Codigo: data.Codigo,
        Nombre: data.Nombre,
      };
      this.form.tratamientos.push(temp);
    },
    async updateDientes(diente) {
      let index = this.form.dientes.findIndex((x) => x.id === diente.id);
      let newdientes = new Array(...this.form.dientes);
      if (index !== -1) {
        newdientes[index] = new DienteClass(diente);
      } else {
        newdientes.push(new DienteClass(diente));
      }
      this.form.dientes = newdientes;
    },
    async dienteSelected(data) {
      if (!this.condicion) return;
      let diente = data.diente;
      let metaCondicion = this.condiciones.find(
        (item) => item.value === this.condicion
      );
      metaCondicion.estado = this.estado;
      let alter = await this.insertCondicion({
        condiciones: data.condiciones,
        condicion: metaCondicion,
        seccion: null,
      });
      diente.condiciones = new Map(alter);
      this.updateDientes(diente);
      //this.condiciones = new Map(alter);
    },
  },
};
</script>

<style>
</style>
