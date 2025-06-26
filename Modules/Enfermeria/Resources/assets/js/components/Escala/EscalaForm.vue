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
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
          <v-card-text class="pt-3" ref="form">
          <v-row>
              <v-col class="d-flex" cols="12" sm="4">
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
              <v-col class="d-flex" cols="12" sm="8">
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
            <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="d-flex py-2">
                                    <v-icon left :size="20">mdi-numeric</v-icon>
                                    RANGO DE EDAD
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row dense>
                                        <v-col cols="12">
                                            <v-text-field dense outlined
                                                label="Edad Mínima"
                                                v-model="form.Menor"
                                                hide-details="auto"
                                                :error="form.errors.has('Menor')"
                                                :error-messages="form.errors.get('Menor')"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            >
                                              <template slot="append-outer">
                                                        <v-select dense outlined 
                                                          hide-details="auto" class="input-prepend"
                                                          v-model="form.IdEdadMenor"
                                                          :items="meta.tipoEdades"
                                                          item-text="text"
                                                          item-value="value"
                                                          :readonly="readonly"
                                                          style="transform: translateY(-8px);"
                                                          :error="form.errors.has('IdEdadMenor')"
                                                          :error-messages="form.errors.get('IdEdadMenor')"
                                                        ></v-select>
                                              </template>
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12">
                                            <v-text-field dense outlined
                                                label="Edad Máxima"
                                                v-model="form.Mayor"
                                                hide-details="auto"
                                                :error="form.errors.has('Mayor')"
                                                :error-messages="form.errors.get('Mayor')"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            >
                                              <template slot="append-outer">
                                                        <v-select dense outlined 
                                                          hide-details="auto"
                                                          v-model="form.IdEdadMayor"
                                                          :items="meta.tipoEdades"
                                                          item-text="text"
                                                          item-value="value"
                                                          style="transform: translateY(-8px);"
                                                          :readonly="readonly"
                                                          :error="form.errors.has('IdEdadMayor')"
                                                          :error-messages="form.errors.get('IdEdadMayor')"
                                                        ></v-select>
                                              </template>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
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
        apiResource: '/enfermeria/escalaList',
        icon: "mdi-ruler",
        title: "REGISTRO - ESCALA",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,

        form: new Form({
            Id: null,
            Codigo: null,
            Descripcion: null,
            Mayor: null,
            Menor: null,
            IdEdadMenor: null,
            IdEdadMayor: null,
        }),
        action: null,
        meta: {
          tipoEdades: []
        }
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

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.Id}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Escala Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {

          this.$toast("success", "Escala Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Escala Eliminado!");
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
    async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaEscalasEdades',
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

<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>