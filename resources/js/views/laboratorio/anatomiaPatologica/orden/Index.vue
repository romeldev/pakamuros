<template>
  <v-card elevation="0">
    <v-card-title>
      <v-btn small color="primary" class="mr-2"
      @click="openFormOrden()"
        ><v-icon left> mdi-file-outline </v-icon>AGREGAR</v-btn
      >
      <v-btn small color="primary" class="mr-2"
      @click="openFormOrden('edit')"
        ><v-icon left> mdi-lead-pencil </v-icon>MODIFICAR</v-btn
      >
      <v-btn small color="primary" class="mr-2"
      @click="openFormOrden('search')"
        ><v-icon left> mdi-magnify </v-icon>CONSULTAR</v-btn
      >
    </v-card-title>
    <v-card-text>
      <v-row>
        <v-col cols="4">
          <v-card elevation="0">
            <fieldset>
              <legend>BÚSQUEDA</legend>
              <v-row>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="search.nro_his_cli"
                    label="N° H.C."
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="search.nro_movim"
                    label="N° Movim."
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="search.nro_cuenta"
                    label="N° Cuenta"
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="search.paciente"
                    label="Paciente"
                  ></v-text-field>
                </v-col>
              </v-row>
              <v-row>
                <fieldset>
                  <legend style="font-size: 11px !important">
                    Fechas de movimiento
                  </legend>
                  <v-row>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        type="datetime"
                        placeholder="día/mes/año hora:min"
                        v-mask="['##/##/#### ##:##', '##/##/#### ##:##']"
                        v-model="search.fecha_movim_inicio"
                        label="Fecha Inicio"
                      ></v-text-field>
                    </v-col>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        type="datetime"
                        placeholder="día/mes/año hora:min"
                        v-mask="['##/##/#### ##:##', '##/##/#### ##:##']"
                        v-model="search.fecha_movim_fin"
                        label="Fecha Fin"
                      ></v-text-field>
                    </v-col>
                  </v-row>
                </fieldset>
              </v-row>
              <v-row>
                <fieldset class="mb-1">
                  <legend style="font-size: 11px !important">
                    <input
                      type="checkbox"
                      id="cbox_cpt"
                      v-model="search.filtrar_cpt"
                      value="first_checkbox"
                      class="blue--color"
                    />
                    Filtrar por fechas realizar CPT
                  </legend>
                  <v-row>
                    <v-col class="px-1 py-1 my-1" cols="6">
                      <v-text-field
                        dense
                        hide-details
                        id="cpt_inicio"
                        :disabled="!search.filtrar_cpt"
                        placeholder="día/mes/año"
                        v-mask="['##/##/####', '##/##/####']"
                        v-model="search.fecha_cpt_inicio"
                        label="Fecha Inicio"
                        type="datetime"
                      ></v-text-field>
                    </v-col>
                    <v-col class="px-1 py-1 my-1" cols="6">
                      <v-text-field
                        dense
                        hide-details
                        asp-format="{0:dd-MM-yyyy}"
                        id="cpt_fin"
                        :disabled="!search.filtrar_cpt"
                        v-model="search.fecha_cpt_fin"
                        placeholder="día/mes/año"
                        v-mask="['##/##/####', '##/##/####']"
                        label="Fecha Fin"
                        type="datetime"
                      ></v-text-field>
                    </v-col>
                  </v-row>
                </fieldset>
              </v-row>
            </fieldset>
          </v-card>
        </v-col>
        <v-col cols="4">
          <v-card elevation="0" style="height: 100%">
            <fieldset>
              <legend>BOLETAS PENDIENTES</legend>
            </fieldset>
          </v-card>
        </v-col>
      </v-row>
      <v-row>
        <fieldset class="mx-4" height="35vh">
          <legend>LISTADO DE ORDENES</legend>
        </fieldset>
      </v-row>
      <v-row>
        <fieldset class="mx-4" height="35vh">
          <legend>DETALLE DE LA ORDEN</legend>
        </fieldset>
      </v-row>
    </v-card-text>
    <form-orden
      :showModal.sync="showFormOrden"
      :action.sync="actionFormOrden"
      :ordenId="ordernId"
      :return.sync="returnFormOrden"
    ></form-orden>
  </v-card>
</template>

<script>
export default {
  name: "patologia",
  components: {
    FormOrden: () => import("./FormOrden.vue"),
  },
  data: () => ({
    showFormOrden: true,
    actionFormOrden: "new",
    returnFormOrden: {},
    ordernId: 0,
    search: {
      nro_his_cli: "",
      nro_movim: "",
      nro_cuenta: "",
      paciente: "",
      fecha_movim_inicio: "",
      fecha_movim_fin: "",
      filtrar_cpt: false,
      fecha_cpt_inicio: "",
      fecha_cpt_fin: "",
    },
  }),
  watch: {
    "search.filtrar_cpt": {
      handler: function (val, oldVal) {},
    },
  },
  created() {},
  mounted() {
    let currentDate = new Date()
      .toLocaleString("en-GB", { timeZone: "America/Lima" })
      .substr(0, 10);
    this.search.fecha_movim_inicio = `${currentDate} 07:00`;
    this.search.fecha_movim_fin = `${currentDate} 19:00`;
    this.search.fecha_cpt_inicio = currentDate;
    this.search.fecha_cpt_fin = currentDate;
  },
  methods: {
      openFormOrden(action='new'){
          this.actionFormOrden = action;
          this.showFormOrden = true;
      }
  },
};
</script>
<style>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 2px !important;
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
</style>
