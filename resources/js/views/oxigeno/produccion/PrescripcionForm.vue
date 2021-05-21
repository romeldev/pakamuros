<template>
  <v-dialog v-model="dialogState" max-width="85vw">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="auto">
            <div class="input-group">
              <span class="input-group-text input-x-small" id="input-date"
                >Fecha Apertura:
              </span>
              <input
                class="form-control input-x-small"
                v-model="editedItem.fecha_apertura"
                placeholder="día/mes/año"
                label="Fecha Inicio"
              />
            </div>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: { dialog: { type: Boolean, default: false } },
  data: () => ({
    editedItem: {
      id_paciente: "",
      cantidad: 0,
      lote: "",
      fecha_apertura: "",
      hora_apertura: "",
    },
    errors: [],
  }),
  computed: {
    formTitle() {
      return "Formulario Nueva Prescripción";
    },
    dialogState: {
      get() {
        return this.dialog;
      },
      set(val) {
        this.$emit("update:dialog", val);
      },
    },
  },
  mounted() {
    let id = this.$store.getters.GET_USER_ID;
    let date = new Date().toLocaleString("en-GB", { timeZone: "America/Lima" });
    this.editedItem.fecha_apertura = date.substr(0, 10);
    this.editedItem.hora_apertura = date.substr(11, 17);
  },
};
</script>

<style>
</style>
