<template>
  <CSimpleForm
    title="APERTURA DE CAJA"
    icon="mdi-cash-register"
    :showModal="showModal"
    @click:close="close()"
    @click:save="save()"
  >
    <template slot="body">
      <v-row>
        <v-col cols="12">
          <v-text-field
            v-model="userName"
            readonly
            hide-details="auto"
            label="Cajero"
            outlined
            dense
          ></v-text-field>
        </v-col>
        <v-col cols="12">
          <v-autocomplete
            v-model="form.caja_id"
            :items="cajas"
            hide-details="auto"
            label="Caja"
            :loading="loading"
            :error-messages="form.errors.get('caja_id')"
            :disabled="loading"
            outlined
            dense clearable
          ></v-autocomplete>
        </v-col>
        <v-col cols="12">
          <v-autocomplete
            v-model="form.turno_id"
            :items="turnos"
            hide-details="auto"
            :error-messages="form.errors.get('turno_id')"
            label="Turno"
            :loading="loading"
            :disabled="loading"
            outlined
            dense clearable
          ></v-autocomplete>
        </v-col>
      </v-row>
    </template>
  </CSimpleForm>
</template>

<script>
import { mapGetters, mapActions, mapMutations } from "vuex";
export default {
  props: {
    icon: { type: String, default: "" },
    title: { type: String, default: "" },
    width: { type: String, default: "200mm" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  data: () => ({
    showModal: false,
    loading: false,
    form: new Form({
      caja_id: null,
      turno_id: null,
      close_anothers: false,
    }),
  }),
  computed: {
    ...mapGetters({
      user: "GET_USER",
      cajas: "caja/config/GET_CAJAS",
      turnos: "caja/config/GET_TURNOS",
    }),
    userName() {
      return `${this.user.Nombres} ${this.user.ApellidoPaterno} ${this.user.ApellidoMaterno}`;
    },
  },
  mounted() {
    this.fetch_crud();
  },
  methods: {
    ...mapMutations({
      setGestion: "caja/opening/SET_GESTION",
    }),
    ...mapActions({
      fetch_crud: "caja/config/FETCH_OPENING_CRUD",
    }),
    clearForm() {
      this.form.clear();
      this.form.reset();
    },
    open() {
      this.showModal = true;
    },
    save() {
      this.loading = true;
      this.form
        .post("/caja/aperturar")
        .then(({ data }) => {
          this.setGestion(data);
          this.close();
        })
        .catch((error) => {
          if (error.response) {
            this.process_err_response(error.response);
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    process_err_response({ data, status }) {
      if (status == 422) {
        let errors = data.errors;
        let message = data.message;
        switch (errors) {
          case "ERRORCAJA001":
            this.close_another_opening(message);
            break;

          default:
            break;
        }
      }
    },
    close_another_opening(message) {
      this.$store.dispatch("SHOW_CONFIRM", {
        title: "¿Desea cerrar otras aperturas?",
        message: message,
        callback: () => {
          this.form.close_anothers = true;
          this.save();
        },
      });
    },
    close() {
      this.clearForm();
      this.showModal = false;
      this.$emit("click.close");
    },
  },
};
</script>

<style>
</style>
