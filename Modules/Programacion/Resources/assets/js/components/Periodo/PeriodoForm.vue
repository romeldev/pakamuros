<template>
  <v-dialog
    v-model="dialog"
    width="600"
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
          <!-- Mensaje de error al eliminar -->
          <v-col cols="12" v-if="deleteError">
            <v-alert type="error" outlined dense dismissible @input="deleteError = null">
              {{ deleteError }}
            </v-alert>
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
      deleteError: null,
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
      this.deleteError = null;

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
      this.deleteError = null;
    },

    async onSubmit() {

      try {
        this.saving = true;
        this.form.clear();
        this.deleteError = null;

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
        if (error.response) {
          // Capturar error específico de eliminación
          if (error.response.status === 400 && this.action === 'delete') {
            this.deleteError = error.response.data.error || 'No se puede eliminar el periodo';
          } else {
            this.$toast("error", error.message);
          }
        } else {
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
      this.deleteError = null;
    },
  },
};
</script>

<style>
</style>
