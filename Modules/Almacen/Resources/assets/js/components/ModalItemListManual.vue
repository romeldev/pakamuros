<template>
  <div class="text-center">
    <v-dialog v-model="dialog" persistent :max-width="dialogWidth">
      <template v-slot:activator="{ on, attrs }">
        <v-btn block v-bind="attrs" v-on="on" color="primary"
          >{{btnText}}</v-btn
        >
      </template>
      <v-card>
        <v-card-title>
          <h6>NUEVA LISTA DE BIENES</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-form ref="form">
            <div class="row">
              <div class="col-12">
                <modal-item-search @selected="addBien"></modal-item-search>
              </div>
              <div class="col-12">
                <v-data-table
                  dense
                  :headers="tableHeaders"
                  :items="newList"
                  class="elevation-1"
                  disable-sort
                  disable-pagination
                  disable-filtering
                  hide-default-footer
                >
                  <template v-slot:[`item.unidad_medida`]="{ item }">
                    {{ item.unidad_medida.NOMBRE }}
                  </template>
                  <template v-slot:[`item.lote`]="{ item }">
                    <v-text-field
                      dense
                      hideDetails
                      v-model="item.lote"
                      outlined
                    ></v-text-field>
                  </template>
                  <template v-slot:[`item.precio`]="{ item }">
                    <v-text-field
                      dense
                      hideDetails
                      type="number"
                      v-model="item.precio"
                      outlined
                    ></v-text-field>
                  </template>
                  <template v-slot:[`item.cantidad`]="{ item }">
                    <v-text-field
                      dense
                      hideDetails
                      type="number"
                      v-model="item.cantidad"
                      outlined
                    ></v-text-field>
                  </template>
                  <template v-slot:[`item.fecha_vencimiento`]="{ item }">
                    <v-text-field
                      dense
                      hideDetails
                      type="date"
                      v-model="item.fecha_vencimiento"
                      outlined
                    ></v-text-field>
                  </template>
                  <template v-slot:[`item.action`]="{ item, index }">
                    <v-btn
                      icon
                      small
                      v-if="item.edit"
                      title="Eliminar"
                      @click="removeTable(item, index)"
                    >
                      <v-icon small color="red">mdi-close</v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
            </div>
          </v-form>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="danger" text @click="close()"> Cerrar</v-btn>
          <v-btn color="primary" text @click="add()">
            GUARDAR NUEVA LISTA</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import ModalItemSearch from "./ModalItemSearch.vue";
export default {
  components: { ModalItemSearch },
  props: {
    dialogWidth: { type: String, default: "65rem" },
    btnText: { type: String, default: "CREAR LISTA DE BIENES" },
  },
  data: () => ({
    dialog: false,
    rules: {
      required: (value) => !!value || "Requerido.",
    },
    newList: [],
    tableHeaders: [],
  }),
  created() {
    this.tableHeaders = [
      { value: "NOMBRE_ITEM", text: "NOMBRE" },
      { value: "unidad_medida", text: "UNI. MED." },
      { value: "lote", text: "LOTE", width: "8rem" },
      { value: "precio", text: "PRECIO", width: "8rem" },
      { value: "cantidad", text: "CANT.", width: "8rem" },
      { value: "fecha_vencimiento", text: "F.VENC.", width: "8rem" },
      { value: "action", text: "", width: "2rem" },
    ];
  },
  methods: {
    close() {
      this.dialog = false;
      this.newList = [];
    },
    addBien(bien) {
      let bienCode = `${bien.GRUPO_BIEN}${bien.CLASE_BIEN}${bien.FAMILIA_BIEN}${bien.ITEM_BIEN}`;
      let index = this.newList.findIndex(
        (x) =>
          bienCode ==
          `${x.GRUPO_BIEN}${x.CLASE_BIEN}${x.FAMILIA_BIEN}${x.ITEM_BIEN}`
      );
      if (index != -1) return;
      bien.edit = true;
      this.newList.push(bien);
    },
    add() {
      if (this.validateForm()) {
        this.$emit("add", this.newList);
        Toast.fire({
          icon: "success",
          title: "NUEVA LISTA DE BIENES CARGADA SATISFACTORIAMENTE",
        });
        this.close();
      }
    },
    validateForm() {
      return this.newList.every(
        (x) =>
          !this.isNull(x.lote) &&
          !this.isNull(x.precio) &&
          !this.isNull(x.cantidad)
      );
    },
    removeTable(item, index) {
        this.newList.splice(index, 1);
    },
  },
};
</script>

<style>
</style>
