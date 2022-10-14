<template>
  <v-card>
    <v-card-title>
      <v-toolbar-title>
        <v-icon>mdi-tooth</v-icon>
        Tratamientos
      </v-toolbar-title>
      <v-spacer></v-spacer>
      <v-btn
        color="success"
        @click="$refs.dataRef.getRecordsByFilter()"
        outlined
        ><v-icon>mdi-refresh</v-icon>ACTUALIZAR
      </v-btn>
      <v-btn
        color="primary"
        @click="
          $refs.formRef.openForm({
            action: 'create',
            paciente: paciente,
          })
        "
        outlined
      >
        <v-icon>mdi-plus-circle-outline </v-icon>NUEVO
      </v-btn>
    </v-card-title>
    <v-card-text>
      <c-simple-data-table
        :apiResource="apiResourceWithId"
        :headers="headers"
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
    <Form ref="formRef" :evaluacionId="evaluacionId"></Form>
  </v-card>
</template>

<script>
import Form from "./Form";
export default {
  components: { Form },
  props: {
    evaluacionId: {
      type: Number,
    },
    paciente: {
      type: Object,
    },
  },
  data: () => ({
    apiResource: `ce/atencion/odonto/tratamiento`,
    donwload: false,
    headers: [
      { text: "MOTIVO", value: "motivo_atencion" },
      { text: "ESPECIALISTA", value: "especialista_text" },
      { text: "FECHA", value: "fecha" },
      { text: "ESTADO", value: "estado" },
      { text: "TIPO", value: "tipo" },
      { text: "ACCIONES", value: "actions", sortable: false,width: "8rem" },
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
