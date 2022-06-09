<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        create
        :donwload="donwload"
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> DONACIONES </template>
        <template v-slot:filters>
          <div class="col-md-1 col-lg-1">
            <v-text-field
              dense
              hide-details
              outlined
              v-model="filters.nroHistoria"
              label="Nro HC"
            ></v-text-field>
          </div>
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
                  <v-icon color="error" left dark> mdi-file-pdf </v-icon>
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
      period: "between_dates",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      almacen_id: null,
      nroHistoria: null,
    },
  }),
  mounted() {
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
        text: "Observacion",
        align: "start",
        sortable: false,
        value: "observacion",
      },
      {
        text: "Fecha Sol.",
        align: "start",
        sortable: false,
        value: "fechaSolicitud",
      },
    ];
  },
  methods: {
    callAction(action) {
      console.log(action);
    },
    generateDoc(id) {
      window.open(`/${this.apiResource}/print/${id}`, "_blank");
    },
  },
};
</script>
