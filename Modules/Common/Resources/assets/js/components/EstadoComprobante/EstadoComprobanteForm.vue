<template>
    <v-dialog
      v-model="dialog"
      width="700"
      scrollable
      persistent
      :fullscreen="$vuetify.breakpoint.smAndDown"
    >
      <v-card :loading="loading">
        <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
          <v-spacer></v-spacer>
          <v-btn icon @click="close()">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-3">
          <v-col cols="12" md="12">
            <v-text-field
              dense
              outlined
              type="text"
              :label="'Descripcion'"
              v-model="form.descripcion"
              hide-details="auto"
              :error="form.errors.has('descripcion')"
              :error-messages="form.errors.get('descripcion')"
            ></v-text-field>
          </v-col>
        </v-card-text>


        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="primary"
            @click="onSubmit()"
            v-if="action == 'create'"
            :loading="saving"
            :disabled="loadingForm"
          >
            Guardar
          </v-btn>
          <v-btn
            color="success"
            @click="onSubmit()"
            v-if="action == 'edit'"
            :loading="saving"
            :disabled="loadingForm"
          >
            Actualizar
          </v-btn>
          <v-btn
            color="error"
            @click="onSubmit()"
            v-if="action == 'delete'"
            :loading="saving"
            :disabled="loadingForm"
          >
            Eliminar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </template>

<script>

export default {
  data() {
    return {
      icon: 'mdi-marker-check',
      title: 'Caja Estado de Comprobante',
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        id: null,
        id: null,
        descripcion: null,
      }),
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },
  methods: {
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;

      if (!this.loadedMeta) this.getMeta()

        if (action != 'create') {
            try {
            this.loading = true;
            const itemTemp = JSON.parse(JSON.stringify(item));
            this.form.fill(itemTemp);
            } catch (error) {
            this.$toast("error", "No se pudo recuperar la informacion");
            } finally {
            this.loading = false;
            }
        }

    },

    close() { //puede ser closeForm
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
          this.action === "edit"
            ? "PUT"
            : this.action === "delete"
              ? "DELETE"
              : "POST";
        const url =
          method === "POST"
            ? `/common/estadocomprobante`
            : `/common/estadocomprobante/${this.form.id}`;

        const { data } = await this.form.submit(method, url);

        if (this.action === "create") {
          const descripcionExistente = await this.existeDescripcion(this.form.descripcion);
          if (descripcionExistente) {
            this.$toast("warning", "El estado ya existe.");
            return;
          }

          this.$toast("success", "Estado de Comprobante Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action === "edit") {
          this.$toast("success", "Estado de Comprobante Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action === "delete") {
          this.$toast("info", "Estado de Comprobante Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }

        this.closeForm(); // Asegúrate de cerrar el formulario después de la operación exitosa
      } catch (error) {
        if (error.response && error.response.status !== 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.saving = false;
      }
    },

    async existeDescripcion(descripcion) {
      try {
        const response = await this.$http.get(`/common/estadocomprobante/buscardescripcion?descripcion=${descripcion}`);
        return response.data.success === 'Estado de Comprobante disponible';
      } catch (error) {
        console.error("Error al verificar el Estado de Comprobante existente:", error);
        return false;
      }
    },
    closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

        },
    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = { service: "getMetaUpsForm" };
        const { data } = await this.form.get("/common", { params });
        console.log('datos', data);
        this.meta = data;
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },
  },
};
</script>

  <style scoped>
  </style>
