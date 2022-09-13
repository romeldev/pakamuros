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
        <table>
          <tr>
            <td
              v-for="i in meta.odontograma ? meta.odontograma.sup : []"
              class="text-center"
            >
              <tr>
                <td>
                  <v-text-field
                    :label="`${i.cuadrante}${i.posicion}`"
                    dense
                    hide-details
                    outlined
                  ></v-text-field>
                </td>
              </tr>
              <tr>
                <td>
                  <diente-sup
                    :key="`${i.cuadrante}${i.posicion}`"
                    :id="`${i.cuadrante}${i.posicion}`"
                    :raiz="i.tipo_raiz"
                    :oclusal="i.tipo_oclusal"
                  ></diente-sup>
                </td>
              </tr>
            </td>
          </tr>
        </table>
        <table>
          <tr>
            <td
              v-for="i in meta.odontograma ? meta.odontograma.sup_infante : []"
              class="text-center"
            >
              <tr>
                <td>
                  <v-text-field
                    :label="`${i.cuadrante}${i.posicion}`"
                    dense
                    hide-details
                    outlined
                  ></v-text-field>
                </td>
              </tr>
              <tr>
                <td>
                  <diente-sup
                    :key="`${i.cuadrante}${i.posicion}`"
                    :id="`${i.cuadrante}${i.posicion}`"
                    :raiz="i.tipo_raiz"
                    :oclusal="i.tipo_oclusal"
                  ></diente-sup>
                </td>
              </tr>
            </td>
          </tr>
        </table>
        <table>
          <tr>
            <td
              v-for="i in meta.odontograma ? meta.odontograma.inf_infante : []"
              class="text-center"
            >
              <tr>
                <td>
                  <diente-inf
                    :key="`${i.cuadrante}${i.posicion}`"
                    :id="`${i.cuadrante}${i.posicion}`"
                    :raiz="i.tipo_raiz"
                    :oclusal="i.tipo_oclusal"
                  ></diente-inf>
                </td>
              </tr>
              <tr>
                <td>
                  <v-text-field
                    :label="`${i.cuadrante}${i.posicion}`"
                    dense
                    hide-details
                    outlined
                  ></v-text-field>
                </td>
              </tr>
            </td>
          </tr>
        </table>
        <table>
          <tr>
            <td
              v-for="i in meta.odontograma ? meta.odontograma.inf : []"
              class="text-center"
            >
              <tr>
                <td>
                  <diente-inf
                    :key="`${i.cuadrante}${i.posicion}`"
                    :id="`${i.cuadrante}${i.posicion}`"
                    :raiz="i.tipo_raiz"
                    :oclusal="i.tipo_oclusal"
                  ></diente-inf>
                </td>
              </tr>
              <tr>
                <td>
                  <v-text-field
                    :label="`${i.cuadrante}${i.posicion}`"
                    dense
                    hide-details
                    outlined
                  ></v-text-field>
                </td>
              </tr>
            </td>
          </tr>
        </table>
      </div>
    </template>
  </c-resource-form>
</template>
<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
export default {
  props: { apiResource: { type: String } },
  components: { DienteSup, DienteInf },
  data: () => ({
    icon: "mdi-clipboard-list",
    title: "FICHA DE EVALUACIÓN ODONTOLOGICA",
    dialog: true,
    dialogWidth: "55rem",
    metaService: "getMetaCRUDOdonto", //si es null no hace request
    meta: [],
    loading: false,
    saving: false,
    item: null,
    action: "create",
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
      this.paciente.clear();
      this.atencion.clear();
      this.form.reset();
      this.paciente.reset();
      this.atencion.reset();
      this.$refs.nroCuentaRef.limpiarInput();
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
    cargaSearchNroCuenta(data) {
      this.paciente.innerAssignForm(data.paciente);
      this.atencion.innerAssignForm(data.atencion);
      this.form.servicio_id = data.atencion.IdServicioIngreso;
      this.form.atencion_id = data.atencion.IdAtencion;
      this.form.tipo_edad_id = data.paciente.IdTipoEdad;
      this.form.edad = data.paciente.Edad;
      this.form.edad_text = this.paciente.Edad + " " + this.paciente.TipoEdad;
      this.form.paciente_id = data.paciente.IdPaciente;
    },
    cargaDiagnostico(data) {
      let temp = {
        IdDiagnostico: data.IdDiagnostico,
        CodigoCIE10: data.CodigoCIE10,
        Descripcion: data.Descripcion,
      };
      this.form.diagnosticos.push(temp);
    },
    removeItem(index) {
      this.form.diagnosticos.splice(index, 1);
    },
  },
};
</script>

<style scoped>
/deep/ .desabilitado {
  fill: black;
  stroke: black;
  stroke-width: 1px;
  opacity: 0.3;
}
/deep/ .marcadoAzul {
  fill: none;
  stroke: blue;
  stroke-width: 7px;
}
/deep/ .marcadoVerde {
  fill: green;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoMorado {
  fill: #cc66cc;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoMarron {
  fill: #cc6600;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoAmarillo {
  fill: yellow;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoRojo {
  fill: red;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoNaranja {
  fill: orange;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoTomate {
  fill: tomato;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .diente {
  fill: white;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .raiz {
  fill: white;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .raiz_dotted {
  fill: white;
  stroke: black;
  stroke-width: 1px;
  stroke-dasharray: 5, 5;
}
/deep/ .ausente {
  fill: none;
  opacity: 0;
}
/deep/ .corona {
  fill: none;
  opacity: 0;
}
/deep/ .endodoncia {
  fill: none;
  opacity: 0;
}
/deep/ .implante {
  fill: none;
  opacity: 0;
}
/deep/ polygon:hover {
  fill: red;
}
</style>
