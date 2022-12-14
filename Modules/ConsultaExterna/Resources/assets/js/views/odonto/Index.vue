<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload.sync="donwload"
        :pdf="false"
        :excel="false"
        create
        @clicked="$refs.dataRef.getRecordsByFilter()"
        @crudClicked="$refs.frmRef.openForm($event)"
      >
        <template v-slot:title> ATENCIONES ODONTOLOGICAS </template>
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-4 col-lg-4">
            <v-text-field
              label="Paciente"
              v-model="paciente.ApellidosNombres"
              hide-details
              dense
              outlined
              clearable
              readonly
              append-icon="mdi-account-search-outline"
              clear-icon="mdi-close-circle"
              @click:append="$refs.don_mdl_don.openModal()"
              @click:clear="clearPaciente"
              v-on:keyup.enter="$refs.don_mdl_don.openModal()"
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
        ref="dataRef"
      >
        <template slot="actions" slot-scope="{ item }">
          <v-menu bottom offset-y>
            <template v-slot:activator="{ on, attrs }">
              <v-btn
                class="ma-0"
                v-bind="attrs"
                v-on="on"
                color="primary"
                x-small
              >
                ACCIONES
                <v-icon right>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list dense>
              <v-list-item @click="print(item)">
                <v-list-item-title class="error--text">
                  <v-icon left x-small color="error"> mdi-printer </v-icon>
                  GENERAR PDF
                </v-list-item-title>
              </v-list-item>
              <v-list-item @click="edit(item)">
                <v-list-item-title class="primary--text">
                  <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                  EDITAR
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <odonto-form
      ref="frmRef"
      :apiResource="apiResource"
      @submited="$refs.dataRef.getRecordsByFilter()"
    ></odonto-form>
  </v-card>
</template>

<script>
import OdontoForm from "./components/Form.vue";
import { mapMutations, mapActions } from "vuex";
export default {
  components: { OdontoForm },
  data: () => ({
    donwload: false,
    apiResource: "ce/atencion/odonto",
    headers: [],
    filters: {
      period: "between_dates",
      tipo_periodo: "fecha_admision",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      time_start: null,
      date_end: Moment().format("YYYY-MM-DD"),
      time_end: null,
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      paciente_id: null,
      tipo_servicio_id: null,
      tipo_alta_id: null,
    },
    paciente: new Form({
      IdPaciente: null,
      ApellidosNombres: null,
    }),
  }),
  mounted() {
    this.headers = [
      {
        text: "N° Cuenta",
        align: "start",
        sortable: false,
        value: "cuenta_atencion_id",
      },
      {
        text: "Paciente",
        align: "start",
        sortable: false,
        value: "paciente_text",
      },
      {
        text: "Edad",
        align: "start",
        sortable: false,
        value: "edad_text",
      },
      {
        text: "Especialista",
        align: "start",
        sortable: false,
        value: "especialista_text",
      },
      {
        text: "Ult.Tratamiento",
        align: "start",
        sortable: false,
        value: "fecha_ultimo_tratamiento",
      },
      {
        text: "Reg.",
        align: "start",
        sortable: false,
        value: "fecha_ultimo_tratamiento",
      },
      {
        text: "",
        align: "start",
        sortable: false,
        value: "actions",
        width: "5",
      },
    ];
    this.loadOdontograma();
  },
  methods: {
    ...mapActions({
      loadOdontograma: "ceStore/odonto/LOAD_ODONTOGRAMA",
    }),
    print(orden) {
      window.open(`/${this.apiResource}/print/${orden.id}`, "_blank");
    },
    clearPaciente() {
      this.paciente.clear();
      this.paciente.reset();
      this.filters.paciente_id = null;
    },
    cargarPaciente(value) {
      if (value.IdPaciente) {
        this.paciente.fillForce(value);
        this.filters.paciente_id = value.IdPaciente;
      }
    },
    edit(item) {
      let data = { action: "edit", item: item };
      this.$refs.frmRef.openForm(data);
    },
  },
};
</script>

<style>
</style>
