<template>
  <c-simple-data-table
    :apiResource="apiResourceWithId"
    :headers="headers"
    :donwload.sync="donwload"
    ref="dataRef"
  >
    <template slot="actions" slot-scope="{ item }">
      <v-menu bottom offset-y>
        <template v-slot:activator="{ on, attrs }">
          <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
            ACCIONES
            <v-icon right> mdi-arrow-down-drop-circle-outline </v-icon></v-btn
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
</template>

<script>
export default {
  props: {
    evaluacionId: {
      type: Number,
      required: true,
    },
  },
  data: () => ({
    apiResource: `ce/atencion/odonto/tratamiento`,
    donwload: false,
    headers: [
      { text: "PACIENTE", value: "paciente" },
      { text: "MEDICO", value: "medico" },
      { text: "FECHA", value: "fecha" },
      { text: "ESTADO", value: "estado" },
      { text: "TIPO", value: "tipo" },
      { text: "ACCIONES", value: "actions", sortable: false },
    ],
  }),
  computed: {
    apiResourceWithId() {
      return `${this.apiResource}/${this.evaluacionId}`;
    },
  },
};
</script>

<style>
</style>
