<template>
  <v-dialog v-model="dialogState" max-width="60rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row justify="space-between">
          <v-col cols="auto" class="py-1 px-1">
            <v-autocomplete
              outlined
              dense
              hide-details
              label="Motivo"
              style="width: 20rem !important"
              v-model="editedItem.id_motivo"
              :items="entriesMotivosMovimiento"
              :error-messages="errors.id_motivo"
              item-value="id"
              item-text="nombre"
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="auto" class="py-1 px-1">
            <v-autocomplete
              outlined
              dense
              hide-details
              label="Personal Transporta"
              style="width: 20rem !important"
              v-model="editedItem.id_empleado_transporta"
              :items="entriesEmpleados"
              :error-messages="errors.id_empleado_transporta"
              item-value="IdEmpleado"
            >
            </v-autocomplete>
          </v-col>
        </v-row>
        <hr />
        <!--START Paciente interno externo-->
        <fieldset
          class="mb-7"
          v-if="['1', '2'].some((elem) => elem === editedItem.id_motivo)"
        >
          <legend class="l-s-a">
            <div class="form-check form-check-inline">
              <input
                type="radio"
                class="form-check-input"
                name="procedencia"
                v-model="editedItem.tipo_razon_social"
                value="PACIENTE_INTERNO"
              />
              <label class="form-check-label" for="flexCheckDefault">
                Paciente (Con N° de cuenta)
              </label>
            </div>
            <div
              class="form-check form-check-inline"
              v-if="'2' === editedItem.id_motivo"
            >
              <input
                type="radio"
                class="form-check-input"
                name="procedencia"
                v-model="editedItem.tipo_razon_social"
                value="PACIENTE_EXTERNO"
              />
              <label class="form-check-label" for="flexCheckDefault">
                Externo (Con Boleta)
              </label>
            </div>
          </legend>
          <v-row justify="space-around">
            <v-col
              cols="auto"
              class="py-1 px-1"
              v-if="editedItem.tipo_razon_social === 'PACIENTE_INTERNO'"
            >
              <v-text-field
                dense
                type="number"
                min="0"
                label="N° Cuenta"
                persistent-hint
                outlined
                style="width: 10rem !important"
                v-model="editedItem.id_atencion"
                v-on:keyup.enter="buscarAtencion()"
                append-outer-icon="mdi-magnify"
                @click:append-outer="show.atencionModal = true"
                :error-messages="errors.id_atencion"
                :disabled="action === 'UPDATE'"
              >
              </v-text-field>
            </v-col>
            <v-col
              cols="auto"
              class="py-1 px-1"
              v-if="editedItem.tipo_razon_social === 'PACIENTE_EXTERNO'"
            >
              <div class="input-group">
                <v-text-field
                  dense
                  outlined
                  label="Serie"
                  style="width: 7rem !important"
                  v-model="editedItem.serie"
                  :error-messages="errors.serie"
                  :disabled="action === 'UPDATE'"
                >
                </v-text-field>
                <v-text-field
                  dense
                  outlined
                  label="Correlativo"
                  style="width: 10rem !important"
                  v-model="editedItem.nro_documento"
                  v-on:keyup.enter="buscarComprobante()"
                  append-outer-icon="mdi-magnify"
                  @click:append-outer="buscarComprobante()"
                  :error-messages="errors.nro_documento"
                  :disabled="action === 'UPDATE'"
                >
                </v-text-field>
              </div>
            </v-col>
            <v-col cols="auto" class="py-1 px-1">
              <v-text-field
                dense
                style="width: 17rem !important"
                v-bind:value="editedItem.razon_social"
                label="razon_social"
                disabled
              >
              </v-text-field>
            </v-col>
            <v-col cols="auto" class="py-1">
              <v-text-field
                dense
                v-bind:value="editedItem.servicio_destino"
                placeholder="Servicio"
                label="Servicio"
                disabled
              ></v-text-field>
            </v-col>
          </v-row>
        </fieldset>
        <!--END Paciente interno externo-->
        <!--START Dependencia externa-->
        <fieldset class="mb-7" v-if="'3' === editedItem.id_motivo">
          <legend class="l-s-a">Dependencia Externa</legend>
          <v-row>
            <v-col cols="6" class="py-1 px-1">
              <v-autocomplete
                dense
                outlined
                label="Dependencia externa"
                v-model="editedItem.id_dependencia"
                :items="entriesDependencias"
                :error-messages="errors.id_dependencia"
                item-value="idAlmacen"
                item-text="descripcion"
              >
              </v-autocomplete>
            </v-col>
          </v-row>
        </fieldset>
        <!--END Dependencia externa-->
        <!--START Contenedores-->
        <fieldset
          class="mb-7"
          v-if="['5', '4'].some((element) => element === editedItem.id_motivo)"
        >
          <legend class="l-s-a">Contenedor</legend>
          <v-row>
            <v-col cols="auto" class="py-1 px-1">
              <v-autocomplete
                dense
                outlined
                label="Contenedor"
                v-model="editedItem.id_contenedor"
                style="width: 20rem !important"
                :items="contenedoresItemsFiltered"
                item-value="id"
                @change="getServicioActualContenedor()"
                :error-messages="errors.id_contenedores"
              >
              </v-autocomplete>
            </v-col>
            <v-spacer></v-spacer>
            <v-col
              cols="auto"
              class="py-1 px-1"
              v-if="detalleContenedorSelected != undefined"
            >
              <div>
                Ubi. Actual:
                <b>{{ detalleContenedorSelected.ubicacion_actual }}</b>
              </div>
              <div>
                Propietario:
                <b>{{ detalleContenedorSelected.nom_propietario }}</b>
              </div>
            </v-col>
            <v-spacer></v-spacer>
          </v-row>
        </fieldset>
        <!--END Contenedores-->

        <v-row>
          <v-col cols="auto" class="py-1 px-1">
            <v-autocomplete
              outlined
              dense
              :disabled="'3' === editedItem.id_motivo"
              style="width: 20rem !important"
              label="Serv. Origen"
              v-model="editedItem.id_servicio_origen"
              :items="entriesServicios"
              :error-messages="errors.id_servicio_origen"
              item-value="IdServicio"
              item-text="Nombre"
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="auto" class="py-1 pr-1">
            <v-autocomplete
              outlined
              dense
              :disabled="'3' === editedItem.id_motivo"
              style="width: 15rem !important"
              label="Serv. Destino"
              v-model="editedItem.id_servicio_destino"
              :items="entriesServicios"
              :error-messages="errors.id_servicio_destino"
              item-value="IdServicio"
              item-text="Nombre"
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
              type="date"
              dense
              v-model="editedItem.fecha_traslado"
              :error-messages="errors.fecha_traslado"
              placeholder="día/mes/año"
              label="Fecha traslado"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
              dense
              style="width: 6rem !important"
              v-model="editedItem.hora_traslado"
              type="time"
              label="Hora traslado"
              :error-messages="errors.hora_traslado"
            ></v-text-field>
          </v-col>
        </v-row>
        <hr />
        <fieldset
          class="mb-1"
          v-if="
            ['1', '2', '3'].some((element) => element === editedItem.id_motivo)
          "
        >
          <legend>Contenedores</legend>
          <v-row>
            <v-col cols="auto" class="py-1 px-1">
              <v-autocomplete
                outlined
                dense
                label="Contenedor"
                :items="contenedoresItemsFiltered"
                v-model="contenedorSelected"
                append-outer-icon="mdi-plus-circle-outline"
                @click:append-outer="addContenedores()"
                return-object
                :error-messages="errors.id_contenedores"
              >
              </v-autocomplete>
            </v-col>
          </v-row>
          <v-row>
            <v-col cols="12" class="py-1 px-1">
              <v-data-table
                :headers="headers"
                no-data-text="No se ha seleccionado ninguna fuente de oxigeno"
                full-width
                dense
                :items="editedItem.contenedores"
                :footer-props="{
                  'items-per-page-options': [5],
                }"
                :items-per-page="5"
                ><template v-slot:item.actions="{ item }">
                  <v-btn icon @click="removeContenedor(item)"
                    ><v-icon color="error">mdi-minus-circle-outline</v-icon>
                  </v-btn>
                </template>
              </v-data-table>
            </v-col>
          </v-row>
        </fieldset>
        <modal-atencion-by-paciente
          :showModal.sync="show.atencionModal"
          :return.sync="atencion"
        ></modal-atencion-by-paciente>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GUARDAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import ModalAtencionByPaciente from "../../recursosGenerales/ModalAtencionByPaciente.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    action: { type: String, required: true },
    item: { type: Object },
  },
  components: {
    ModalAtencionByPaciente,
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_motivo: "4",
      is_externo: false,
      id_contenedor: null,
      tipo_razon_social: null,
      serie: null,
      nro_documento: null,
      id_atencion: null,
      id_paciente: null,
      id_dependencia: null,
      razon_social: null,
      id_servicio_origen: null,
      id_servicio_destino: null,
      servicio_destino: null,
      id_empleado_registra: null,
      id_empleado_transporta: null,
      id_empleado_recepciona: null,
      fecha_traslado: null,
      hora_traslado: null,
      contenedores: [],
      observacion: null,
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    entriesMotivosMovimiento: [],
    entriesServicios: [],
    entriesPrescriptores: [],
    entriesContenedoresItems: [],
    entriesDependencias: [],
    entriesEmpleados: [],
    show: {
      atencionModal: false,
    },
    atencion: {
      ApellidosNombres: null,
      IdAtencion: null,
      Servicio: null,
    },
    comprobante: {
      RazonSocial: null,
      detalles: [],
    },
    contenedorSelected: null,
    headers: [],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.action === "CREATE"
        ? "Nuevo Movimiento"
        : "Actualizar Movimiento";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.action === "UPDATE") {
            this.editedItem = this.item;
            this.editedItem.receta = null;
          }
          this.getFormFilters();
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.clearEditedItem();
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
    contenedoresItemsFiltered() {
      return this.entriesContenedoresItems.filter((entry) => {
        let { id_servicio_actual } = entry;
        let id_motivo = this.editedItem.id_motivo;
        if (id_motivo === "4" || id_motivo === "5") {
          return id_servicio_actual !== "1276";
        } else {
          return id_servicio_actual == "1276";
        }
      });
    },
    detalleContenedorSelected() {
      return this.contenedoresItemsFiltered.find((element) => {
        return this.editedItem.id_contenedor === element.id;
      });
    },
  },
  watch: {
    atencion(val) {
      this.editedItem.id_atencion = val.IdAtencion;
      this.editedItem.razon_social = val.ApellidosNombres;
      this.editedItem.servicio_destino = val.Servicio;
      this.editedItem.id_paciente = val.IdPaciente;
      this.editedItem.id_servicio_destino = val.IdServicio;
    },
    "editedItem.id_motivo": {
      handler: function (val, oldVal) {
        //1276 almacen de oxigeno
        this.editedItem.contenedores = [];
        this.editedItem.id_servicio_destino = null;
        this.editedItem.id_dependencia = null;
        if (val === "1" || val === "2" || val === "3") {
          this.editedItem.id_servicio_origen = "1276";
          this.editedItem.tipo_razon_social = "PACIENTE_INTERNO";
        }
        if (val === "3") {
          this.editedItem.tipo_razon_social = "DEPENDENCIA";
          this.editedItem.id_servicio_destino = "1277";
        }
        if (val === "5") {
          this.editedItem.id_servicio_destino = "1276";
        }
      },
    },
    "atencion.IdAtencion": {
      handler: function (val, oldVal) {
        this.editedItem.id_atencion = val;
      },
    },
    "editedItem.tipo_razon_social": {
      handler: function (val, oldVal) {
        this.clearAtencion();
        this.clearComprobante();
      },
    },
    "editedItem.id_dependencia": {
      handler: function (val, oldVal) {
        let dependencia = this.entriesDependencias.find((element) => {
          return this.editedItem.id_dependencia === element.idAlmacen;
        });
        console.log(dependencia)
        if (dependencia === Object(dependencia)) {
            console.log(dependencia)
          this.editedItem.razon_social = dependencia.descripcion;
        }
      },
    },
    "comprobante.RazonSocial": {
      handler: function (val, oldVal) {
        this.editedItem.razon_social = val;
      },
    },
  },
  mounted() {
    this.headers = [
      { text: "Serie", value: "serie", sortable: false, width: "15%" },
      { text: "Tipo", value: "tipo", sortable: false, width: "10%" },
      { text: "Capacidad", value: "capacidad", sortable: false, width: "10%" },
      {
        text: "Disponibilidad",
        value: "disponibilidad",
        sortable: false,
        width: "10%",
      },
      {
        text: "Ubi. Actual",
        value: "ubicacion_actual",
        sortable: false,
        width: "20%",
      },
      {
        text: "Propietario",
        value: "nom_propietario",
        sortable: false,
        width: "28%",
      },
      { text: "", value: "actions", sortable: false, width: "7%" },
    ];
  },
  methods: {
    initState() {
      let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_traslado = date.substr(0, 10);
      this.editedItem.hora_traslado = date.substr(11, 17);
    },
    buscarAtencion() {
      this.loading = true;
      axios
        .post("/api/oxigeno/buscar/atenciones", {
          tipo: "IdAtencion",
          parametro: this.editedItem.id_atencion,
        })
        .then(({ data }) => {
          if (data.resultado.data.length > 0) {
            this.atencion = data.resultado.data[0];
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    buscarComprobante() {
      this.loading = true;
      axios
        .post("/api/oxigeno/buscar/comprobante", {
          serie: this.editedItem.serie,
          nro_documento: this.editedItem.nro_documento,
        })
        .then(({ data }) => {
          if (data.resultados.length > 0) {
            this.comprobante = data.resultados[0];
          }
        })
        .catch((error) => {
          if (error.response) {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getFormFilters() {
      axios
        .post("/api/oxigeno/movimiento-contenedor/movimiento-form-filters")
        .then(({ data }) => {
          this.entriesMotivosMovimiento = data.motivos;
          this.entriesContenedoresItems = data.contenedores;
          this.entriesServicios = data.servicios;
          this.entriesDependencias = data.dependencias;
          this.entriesEmpleados = data.empleados;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    getServicioActualContenedor() {
      axios
        .post(
          `/api/oxigeno/movimiento-contenedor/contenedor/servicio-actual?id_contenedor=${this.editedItem.id_contenedor}`
        )
        .then(({ data }) => {
          this.editedItem.id_servicio_origen = data.current_location;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado_registra = id;
      let resp = [];
      if (
        ["1", "2", "3"].some((element) => element === this.editedItem.id_motivo)
      ) {
        this.editedItem.contenedores.forEach((element) => {
          resp.push(element.id);
        });
      } else {
        if (this.editedItem.id_contenedor != null) {
          resp.push(this.editedItem.id_contenedor);
        }
      }
      this.editedItem.id_contenedores = resp;
      let url_action =
        this.action === "UPDATE"
          ? "/api/oxigeno/movimiento-contenedor/update"
          : "/api/oxigeno/movimiento-contenedor/store";
      axios
        .post(url_action, this.editedItem)
        .then(({ data }) => {
          if (data.status == "200") {
            this.$emit("update:action", "SUCCESS");
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.dialogState = false;
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
          if (error.response.status == 422) {
            //console.log(errors);
            this.errors = error.response.data.errors;
          }
          // console.log(error.config);
        });
    },
    clearEditedItem() {
      this.editedItem = {
        id_motivo: "4",
        is_externo: false,
        tipo_razon_social: "PACIENTE_INTERNO",
        serie: null,
        nro_documento: null,
        id_atencion: null,
        id_paciente: null,
        razon_social: null,
        id_servicio_origen: null,
        id_servicio_destino: null,
        servicio_destino: null,
        id_empleado_registra: null,
        id_empleado_transporta: null,
        id_empleado_recepciona: null,
        fecha_traslado: null,
        hora_traslado: null,
        contenedores: [],
        observacion: null,
      };
    },
    clearAtencion() {
      Object.assign(this.atencion, {
        ApellidosNombres: null,
        IdAtencion: null,
        Servicio: null,
      });
    },
    clearComprobante() {
      Object.assign(this.comprobante, {
        RazonSocial: null,
        detalles: [],
      });
    },
    addContenedores() {
      if (this.contenedorSelected != null) {
        let foundIndex = null;
        foundIndex = this.editedItem.contenedores.findIndex(
          (x) => x.id === this.contenedorSelected.id
        );
        if (foundIndex === -1) {
          this.editedItem.contenedores.push(this.contenedorSelected);
          this.contenedorSelected = null;
        } else {
          window.alert("Contendor ya registrado");
        }
      } else {
        window.alert("Seleccione primero un contenedor");
      }
    },
    removeContenedor(item) {
      let foundIndex = null;
      foundIndex = this.editedItem.contenedores.findIndex(
        (x) => x.id === item.id
      );
      if (foundIndex != -1) {
        this.editedItem.contenedores.splice(foundIndex, 1);
      }
    },
  },
};
</script>


<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 1px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
  height: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
.l-s-a {
  display: flex !important;
  justify-content: space-around !important;
}
</style>
