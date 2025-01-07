<template>
  <v-dialog
    v-model="dialog"
    width="450"
    scrollable
    persistent
    :fullscreen="$vuetify.breakpoint.xsOnly"
  >
  <v-card :loading="loading">
      <v-card-title>
        <v-icon left v-if="icon">{{ icon }}</v-icon>
        {{ title }}

        <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
        <v-row>
          <!-- Periodo-->
          <v-col cols="12" md="12">
            <v-text-field
              dense outlined
              type="month"
              :label="'Periodo'"
              v-model="form.AnioMes"
              hide-details="auto"
              :error="form.errors.has('AnioMes')"
              :error-messages="form.errors.get('AnioMes')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="primary"
          @click="onSubmit()"
          v-if="action == 'create'"
          :loading="saving"
          :disabled="loadingForm"
          >Crear</v-btn
        >
        <v-btn
          color="success"
          @click="onSubmit()"
          v-if="action == 'edit'"
          :loading="saving"
          :disabled="loadingForm"
          >Actualizar</v-btn
        >
        <v-btn
          color="error"
          @click="onSubmit()"
          v-if="action == 'delete'"
          :loading="saving"
          :disabled="loadingForm"
          >Eliminar</v-btn
        >
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { months } from 'moment';
export default {
  data() {
    return {
      icon: "mdi-calendar",
      title: "GESTIÓN - PERIODOS",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        IdPeriodoProgramacion: null,
        AnioMes: null,
        Abierto: 1,
      }),
      action: null,
    };
  },
        computed: {
            readonly() {
                return ['delete', 'show'].includes(this.action)
            },
            clearable() {
                return ['create', 'edit'].includes(this.action)
            },
        },
  methods: {
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;

      if (action != "create") {
        this.form.fill(item);
      } else {
        this.form.AnioMes = this.$moment().format("YYYY-MM");
      }
    },

    close() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;
    },

    async onSubmit() {

      try {
        this.saving = true;
        this.form.clear();

        const method =
          this.action == "edit"
            ? "PUT"
            : this.action == "delete"
            ? "DELETE"
            : "POST";
        const url =
          method == "POST"
            ? `/programacion/periodos`
            : `/programacion/periodos/${this.form.IdPeriodoProgramacion}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {
          this.$toast("success", "Periodo Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Periodo Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Periodo Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }
        this.closeForm();
      } catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.saving = false;
      }
    },

    closeForm() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.index = null;
      this.dialog = false;
    },
  },
};
</script>

<style>
</style>
