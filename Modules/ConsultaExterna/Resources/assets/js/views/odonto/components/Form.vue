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
        <div>
          <svg
            height="100"
            width="50"
            v-for="i in meta.odontograma ? meta.odontograma.sup_der : []"
            :key="`${i.cuadrante}${i.posicion}`"
            :id="`${i.cuadrante}${i.posicion}`"
          >
            <polygon
              points="10,15 15,10 50,45 45,50"
              estado="4"
              value="6"
              class="ausente"
            />
            <polygon
              points="45,10 50,15 15,50 10,45"
              estado="4"
              value="7"
              class="ausente"
            />
            <circle
              cx="30"
              cy="30"
              r="16"
              estado="8"
              value="8"
              class="corona"
            />
            <circle
              cx="30"
              cy="30"
              r="20"
              estado="3"
              value="9"
              class="endodoncia"
            />
            <polygon
              points="50,10 40,10 10,26 10,32 46,32 10,50 20,50 50,36 50,28 14,28"
              estado="6"
              value="10"
              class="implante"
            />

            <!--START RAIZ-->
            <g>
              <polygon points="15,60 30,10 45,60" class="raiz" />
              <polygon points="10,60 20,10 30,60 40,10 50,60" class="raiz" />
            </g>
            <!--END RAIZ-->
            <polygon
              points="10,60 50,60 40,70 20,70"
              estado="0"
              value="1"
              class="diente"
            />
            <polygon
              points="50,60 50,100 40,90 40,70"
              estado="0"
              value="2"
              class="diente"
            />
            <polygon
              points="50,100 10,100 20,90 40,90"
              estado="0"
              value="3"
              class="diente"
            />
            <polygon
              points="10,100 20,90 20,70 10,60"
              estado="0"
              value="4"
              class="diente"
            />
            <polygon
              points="20,70 40,70 40,90 20,90"
              estado="0"
              value="5"
              class="diente"
            />
          </svg>
        </div>
      </div>
    </template>
  </c-resource-form>
</template>
<script>
export default {
  props: { apiResource: { type: String } },
  components: {},
  data: () => ({
    icon: "mdi-clipboard-list",
    title: "FICHA DE EVALUACIÓN ODONTOLOGICA",
    dialog: true,
    dialogWidth: "60rem",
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

.desabilitado {
  fill: black;
  stroke: black;
  stroke-width: 1px;
  opacity: 0.3;
}
.marcadoAzul {
  fill: none;
  stroke: blue;
  stroke-width: 7px;
}
.marcadoVerde {
  fill: green;
  stroke: black;
  stroke-width: 1px;
}
.marcadoMorado {
  fill: #cc66cc;
  stroke: black;
  stroke-width: 1px;
}
.marcadoMarron {
  fill: #cc6600;
  stroke: black;
  stroke-width: 1px;
}
.marcadoAmarillo {
  fill: yellow;
  stroke: black;
  stroke-width: 1px;
}
.marcadoRojo {
  fill: red;
  stroke: black;
  stroke-width: 1px;
}
.marcadoNaranja {
  fill: orange;
  stroke: black;
  stroke-width: 1px;
}
.marcadoTomate {
  fill: tomato;
  stroke: black;
  stroke-width: 1px;
}
.diente {
  fill-opacity: 0;
  stroke: black;
  stroke-width: 1px;
}
.raiz {
  fill: white;
  stroke: black;
  stroke-width: 1px;
}
.ausente {
  fill: none;
  opacity: 0;
}
.corona {
  fill: none;
  opacity: 0;
}
.endodoncia {
  fill: none;
  opacity: 0;
}

.implante {
  fill: none;
  opacity: 0;
}
</style>
