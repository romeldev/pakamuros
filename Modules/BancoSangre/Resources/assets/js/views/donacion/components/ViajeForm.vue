<template>
  <div class="text-center">
    <v-dialog v-model="dialog" persistent :max-width="dialogWidth">
      <template v-slot:activator="{ on, attrs }">
        <v-btn block v-bind="attrs" v-on="on" color="primary"
          >REGISTRAR VIAJE</v-btn
        >
      </template>
      <v-card>
        <v-card-title>
          <h6>REGISTRO DE VIAJE</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-form ref="form">
            <div class="row">
              <div class="col-sm-6">
                <v-text-field
                  v-model="form.fechaViaje"
                  :max="dateMax"
                  :rules="[rules.required]"
                  hideDetails="auto"
                  outlined
                  type="date"
                  dense
                  label="Fecha Viaje"
                ></v-text-field>
              </div>
              <div class="col-sm-6">
                <v-text-field
                  v-model="form.lugar"
                  :rules="[rules.required]"
                  hideDetails="auto"
                  outlined
                  dense
                  label="Lugar"
                ></v-text-field>
              </div>
              <div class="col-sm-6">
                <v-select
                  v-model="permanencia"
                  :items="meta.permanencias"
                  :rules="[rules.required]"
                  hideDetails="auto"
                  outlined
                  dense
                  label="Duracion"
                ></v-select>
              </div>
              <div class="col-sm-6">
                <v-text-field
                  v-model="form.valorPermanencia"
                  :rules="[rules.required]"
                  hideDetails="auto"
                  outlined
                  dense
                  label="Permanencia"
                ></v-text-field>
              </div>
            </div>
          </v-form>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="danger" text @click="close()"> Cerrar</v-btn>
          <v-btn color="primary" text @click="add()"> Agregar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
export default {
  props: {
    dialogWidth: { type: String, default: "40rem" },
  },
  data: () => ({
    dialog: false,
    dateMax: Moment().format("YYYY-MM-DD"),
    meta: [],
    rules: {
      required: (value) => !!value || "Requerido.",
    },
    form: new Form({
      id: null,
      lugar: null,
      valorPermanencia: null,
      permanencia_id: null,
      permanencia: null,
      fechaViaje: null,
      id_postulante: null,
      edit: true,
    }),
  }),
  computed: {
    permanencia: {
      get() {
        return this.form.permanencia_id;
      },
      set(val) {
        if (val) {
          var found = this.meta.permanencias.find(
            (element) => element.value == val
          );
          this.form.permanencia_id = found.value;
          this.form.permanencia = found.text;
        }
      },
    },
  },
  created() {
    this.getMeta();
  },
  methods: {
    close() {
      this.dialog = false;
    },
    async getMeta() {
      try {
        const params = { service: "getPermanencias" };
        const { data } = await this.form.get(`/bancosangre/common`, { params });
        this.meta = data;
      } catch (error) {
        this.$toast(params.service, "danger");
      }
    },
    add() {
      if (this.validateForm()) {
        this.$emit("add", this.form.data());
        this.form.clear();
        this.form.reset();
        this.$refs.form.reset();
        Toast.fire({
          icon: "success",
          title: "VIAJE CARGADO SATISFACTORIAMENTE",
        });
      }
    },
    validateForm() {
      if (!this.form.lugar) {
        return false;
      }
      if (!this.form.valorPermanencia) {
        return false;
      }
      if (!this.form.permanencia_id) {
        return false;
      }
      if (!this.form.fechaViaje) {
        return false;
      }
      return true;
    },
  },
};
</script>

<style>
</style>
