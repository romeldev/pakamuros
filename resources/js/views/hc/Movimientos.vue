<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload="donwload"
        :pdf='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> MOVIMIENTOS DE HC </template>
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-1 col-lg-1">
            <input type="checkbox" v-model="filters.todos" /> TODOS
          </div>
          <div class="col-md-2 col-lg-2">
            <input type="checkbox" v-model="filters.sinRetorno" />
            SIN/DEVOLUCION
          </div>
          <div class="col-md-2 col-lg-2">
            <input type="checkbox" v-model="filters.vencidos" />
            VENCIDOS
          </div>
          <div class="col-md-7 col-lg-7">
            
          </div>
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.departamentos"
              outlined
              dense
              hide-details
              clearable
              label="Departamento"
              v-model="filters.departamentoId"
            >
            </v-autocomplete>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.serviciosDestino"
              outlined
              multiple
              chips
              dense
              hide-details
              clearable
              label="Servicios Destino"
              v-model="servDestSelected"
            >
              <template v-slot:selection="{ item, index }">
                <v-chip v-if="index === 0">
                  <span>{{ item.text }}</span>
                </v-chip>
                <span v-if="index === 1" class="grey--text text-caption">
                  (+{{ servDestSelected.length - 1 }} otros)
                </span>
              </template>
            </v-autocomplete>
          </div>

          <!-- <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.nroHistoria"
              label="Nro HC"
            ></v-text-field>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.apePaterno"
              label="Ape. Paterno"
            ></v-text-field>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.apeMaterno"
              label="Ape. Materno"
            ></v-text-field>
          </div> -->
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.empleados"
              outlined
              multiple
              chips
              dense
              hide-details
              clearable
              label="Archivador"
              v-model="empleadosSelected"
            >
              <template v-slot:selection="{ item, index }">
                <v-chip v-if="index === 0">
                  <span>{{ item.text }}</span>
                </v-chip>
                <span v-if="index === 1" class="grey--text text-caption">
                  (+{{ empleadosSelected.length - 1 }} otros)
                </span>
              </template>
            </v-autocomplete>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.observaciones"
              label="Observaciones"
            ></v-text-field>
          </div>
          <!-- <div class="col-md-2 col-lg-2">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.IdAtencion"
              label="Nro Cuenta"
            ></v-text-field>
          </div> -->

          
          
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        ref="seleccionfiltersref"
      >
        <template slot="fechaSolicitud" slot-scope="{ item }">
          <div>{{ item.fechaSolicitud }} {{ item.horaSolicitud }}</div>
        </template>
        <template slot="devuelto" slot-scope="{ item }">
          <v-chip small label>
            <v-icon v-if="item.vencido" color="error"
            title="SUPERO TIEMPO FUERA"
              >mdi-alert-decagram </v-icon
            >{{ item.devuelto }}
          </v-chip>
        </template>
        <template slot="postulante" slot-scope="{ item }">
          <div>{{ item.postulante.paciente.ApellidosNombres }}</div>
        </template>
        <template slot="estadoexamenfisico" slot-scope="{ item }">
          <c-state :values="item.estadoexamenfisico" small></c-state>
        </template>
        <template slot="precalificacion" slot-scope="{ item }">
          <c-state :values="item.precalificacion" small></c-state>
        </template>
        <template slot="actions" slot-scope="{ item }">
          <c-empty-actions-btn>
            <template slot="appends">
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 1,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'blue--text' : ''"
                >
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Examen Fisico</v-list-item-title
                >
              </v-list-item>
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 2,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'warning--text' : ''"
                >
                  <v-icon color="warning" left dark>
                    mdi-pencil-outline
                  </v-icon>
                  Cuestionario</v-list-item-title
                >
              </v-list-item>
              <v-list-item @click="generateDoc(item.id)">
                <v-list-item-title class="error--text">
                  <v-icon color="error" left dark> mdi-file-document </v-icon>
                  GENERAR DOCUMENTO</v-list-item-title
                >
              </v-list-item>
            </template>
          </c-empty-actions-btn>
        </template>
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "hcMovimientos",
  data: () => ({
    donwload: false,
    apiResource: "hc/movimientos",
    headers: [],
    filters: {
      period: "between_months",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      empleadosId: null,
      ServDestId: null,
      departamentoId: null,
      nroHistoria: null,
      IdAtencion:null,
      observaciones: null,
      apePaterno: null,
      apeMaterno: null,
      sinRetorno: null,
      todos: false,
      vencidos: false,
    },
  }),
  computed: {
    empleadosSelected: {
      get() {
        return JSON.parse(this.filters.empleadosId);
      },
      set(val) {
        if (val.length > 0) {
          this.filters.empleadosId = JSON.stringify(val);
        } else {
          this.filters.empleadosId = null;
        }
      },
    },
    servDestSelected: {
      get() {
        return JSON.parse(this.filters.ServDestId);
      },
      set(val) {
        if (val.length > 0) {
          this.filters.ServDestId = JSON.stringify(val);
        } else {
          this.filters.ServDestId = null;
        }
      },
    },
  },
  mounted() {
    this.loadImcompleteItems();
    this.headers = [
      {
        text: "Id",
        align: "start",
        sortable: false,
        value: "id",
      },
      {
        text: "Paciente",
        align: "start",
        sortable: false,
        value: "paciente",
      },
      {
        text: "HC",
        align: "start",
        sortable: false,
        value: "nroHC",
      },
      {
        text: "Fecha Mov.",
        align: "start",
        sortable: false,
        value: "fechaMovimiento",
      },
      {
        text: "Horas Fuera",
        align: "start",
        sortable: false,
        value: "tiempoFuera",
      },
      {
        text: "Devuelto",
        align: "start",
        sortable: false,
        value: "devuelto",
      },
      {
        text: "Origen",
        align: "start",
        sortable: false,
        value: "origen",
      },
      {
        text: "Destino",
        align: "start",
        sortable: false,
        value: "destino",
      },
      {
        text: "Motivo",
        align: "start",
        sortable: false,
        value: "motivo",
      },
      {
        text: "Archivador",
        align: "start",
        sortable: false,
        value: "empleadoArchivo",
      },
      // {
      //   text: "Fecha Sol.",
      //   align: "start",
      //   sortable: false,
      //   value: "fechaSolicitud",
      // },
      {
        text: "Observacion",
        align: "start",
        sortable: false,
        value: "observacion",
      },
    ];
  },
  methods: {
    callAction(action) {
      //console.log(action);
    },
    generateDoc(id) {
      window.open(`/${this.apiResource}/print/${id}`, "_blank");
    },
    loadImcompleteItems() {
      axios
        .post(`/hc/movimientos/notificacionVencidos`, this.filters)
        .then(({ data }) => {
          data.forEach((element) => {
            this.$store.dispatch("ADD_NOTIFICATION", {
              key: `MovHCVencidos${element.tipo}`,
              class: "ordenes-pendientes text--white",
              message: `${element.cantidad} VENCIDOS EN ${element.tipo}`,
            });
          });
        })
        .catch((error) => {});
    },
  },
};
</script>
