<template>
    <v-dialog
      v-model="dialog"
      width="550"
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
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
          <v-card-text class="pt-3" ref="form">
          <v-row>
              <v-col class="d-flex" cols="12" md="12">
                  <v-text-field
                  v-model="form.Codigo"
                  label="Código"
                  hide-details="auto"
                  :error="form.errors.has('Codigo')"
                  :error-messages="form.errors.get('Codigo')"
                  dense :clearable="clearable"
                  :readonly="readonly"
                  outlined
                  >
                  </v-text-field>
              </v-col>
              <v-col class="d-flex" cols="12" md="12">
                  <v-text-field
                  v-model="form.Descripcion"
                  label="Descripción"
                  :error="form.errors.has('Descripcion')"
                  :error-messages="form.errors.get('Descripcion')"
                  hide-details="auto"
                  dense :clearable="clearable"
                  outlined
                  :readonly="readonly"
                  >
                  </v-text-field>
              </v-col>
            <v-col class="d-flex" cols="6" md="6">
              <v-text-field
                type="time"
                label="Hora Inicio"
                hide-details="auto"
                dense outlined
                v-model="form.Inicio"
                :error="form.errors.has('Inicio')"
                :error-messages="form.errors.get('Inicio')"
                :readonly="readonly"
                :clearable="clearable"
              >
              </v-text-field>
            </v-col>
            <v-col class="d-flex" cols="6" md="6">
              <v-text-field
                type="time"
                label="Hora Fin"
                hide-details="auto"
                dense outlined
                v-model="form.Fin"
                :error="form.errors.has('Fin')"
                :error-messages="form.errors.get('Fin')"
                :readonly="readonly"
                :clearable="clearable"
              >
              </v-text-field>
            </v-col>
            <v-col class="d-flex" cols="12" md="12">
              <v-text-field
                type="color"
                label="Color"
                hide-details="auto"
                dense
                outlined
                v-model="form.Color"
                :readonly="readonly"
                :disabled="readonly"
              >
              </v-text-field>
              <!--v-color-picker
                label="Color"
                v-model="form.Color"
                hide-details="auto"
                :readonly="readonly"
                dense
                outlined
                flat
                hide-canvas
              ></v-color-picker-->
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

export default {
    data() {
        return {
        apiResource: '/enfermeria/turno',
        icon: "mdi-timer",
        title: "REGISTRO - TURNO",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,

        form: new Form({
            Id: null,
            Codigo: null,
            Descripcion: null,
            Inicio: null,
            Fin: null,
            Color: null,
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

      if(action!='create'){
        try{
          this.loading=true;
          //const itemTemp=  JSON.parse(JSON.stringify(item));
          this.form.fill(item);
        }catch(error){
          this.toast('error', 'No se pudo recuperar la informacion!!.')
        }finally{
          this.loading=false
        }
      }
    },
    close() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;

    },
    mounted() {
    },

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.Id}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Turno Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {

          this.$toast("success", "Turno Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Turno Eliminado!");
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

    closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

  },
};
</script>

<style>
</style>
