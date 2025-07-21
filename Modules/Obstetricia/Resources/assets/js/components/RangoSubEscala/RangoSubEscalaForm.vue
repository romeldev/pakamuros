<template>
    <v-dialog
      v-model="dialog"
      width="500"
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
            <!-- Idsubescala -->
                    <v-col cols="12" sm="12" md="12">
                        <v-autocomplete dense outlined
                            :items="meta.subescalasList"
                            label="Sub Escala"
                            v-model="form.IdSubescala"
                            hide-details="auto"
                            :error="form.errors.has('IdSubescala')"
                            :error-messages="form.errors.get('IdSubescala')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
              <v-col class="d-flex" cols="12" sm="12">
                  <v-text-field
                  v-model="form.Descripcion"
                  label="Descripción" outlined
                  :error="form.errors.has('Descripcion')"
                  :error-messages="form.errors.get('Descripcion')"
                  hide-details="auto"
                  dense :clearable="clearable"
                  :readonly="readonly"
                  >
                  </v-text-field>
            </v-col>
            
              <v-col class="d-flex" cols="6" sm="6">
                  <v-text-field
                  v-model="form.Menor"
                  label="Valor Menor"
                  hide-details="auto"
                  :error="form.errors.has('Menor')"
                  :error-messages="form.errors.get('Menor')"
                  dense :clearable="clearable"
                  :readonly="readonly"
                  outlined
                  >
                  </v-text-field>
              </v-col>
              <v-col class="d-flex" cols="6" sm="6">
                  <v-text-field
                  v-model="form.Mayor"
                  label="Valor Mayor"
                  hide-details="auto"
                  :error="form.errors.has('Mayor')"
                  :error-messages="form.errors.get('Mayor')"
                  dense :clearable="clearable"
                  :readonly="readonly"
                  outlined
                  >
                  </v-text-field>
              </v-col>
              <v-col class="d-flex" cols="12" sm="12">
                  <v-text-field
                  v-model="form.Color"
                  label="Color"
                  type="color"
                  hide-details="auto"
                  :error="form.errors.has('Color')"
                  :error-messages="form.errors.get('Color')"
                  dense :clearable="clearable"
                  :readonly="readonly" outlined
                  >
                  </v-text-field>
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
        apiResource: '/enfermeria/subescalarango',
        icon: "mdi-arrange-bring-to-front",
        title: "REGISTRO - RANGO",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,

        form: new Form({
            IdRango: null,
            IdSubescala: null,
            Descripcion: null,
            Menor: null,
            Mayor: null,
            Color: null,
        }),
        meta: {
          subescalasList: []
        },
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

      if(!this.loadedMeta) await this.getMeta()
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
    async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaSubEscalas',
                }
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false;
            }
        },
    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdRango}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Rando de Subescala Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {

          this.$toast("success", "Rando de Subescala Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Rando de Subescala Eliminado!");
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
