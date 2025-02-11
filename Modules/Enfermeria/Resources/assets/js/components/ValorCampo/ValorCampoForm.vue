<template>
    <v-dialog
      v-model="dialog"
      width="650"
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
              <v-col class="d-flex" cols="8" sm="8" md="8">
                  <v-text-field
                  v-model="form.Descripcion"
                  label="Descripción"
                  :error="form.errors.has('Descripcion')"
                  :error-messages="form.errors.get('Descripcion')"
                  hide-details="auto"
                  dense :clearable="clearable"
                  outlined :loading="form.busy"
                  :readonly="readonly"
                  >
                  </v-text-field>
            </v-col>
            <v-col class="d-flex" cols="4" sm="4" md="4">
                  <v-text-field
                  v-model="form.Valor"
                  step="0.5"
                  label="Valor" type="number"
                  :error="form.errors.has('Valor')"
                  :error-messages="form.errors.get('Valor')"
                  hide-details="auto"
                  dense :clearable="clearable"
                  outlined :loading="form.busy"
                  :readonly="readonly"
                  >
                  </v-text-field>
            </v-col>
            <v-col cols="12" sm="6" md="6">
                <v-autocomplete dense outlined
                    :items="meta.subescalaList"
                    label="Selecciona Escala"
                    v-model="form.Idsubescala"
                    hide-details="auto"
                    :loading="form.busy"
                    :error="form.errors.has('Idsubescala')"
                    :error-messages="form.errors.get('Idsubescala')"
                    :clearable="clearable"
                    :readonly="readonly"
                    @change="subEscalaChange"
                ></v-autocomplete>
            </v-col>
            <!-- :items="meta.camposList" -->
            <v-col cols="12" sm="6" md="6">
                <v-autocomplete dense outlined

                    :items="filteredValorCampo"
                    label="Selecciona Campo"
                    v-model="form.IdCampo"
                    hide-details="auto"
                    :loading="form.busy"
                    :error="form.errors.has('IdCampo')"
                    :error-messages="form.errors.get('IdCampo')"
                    :clearable="clearable"
                    :readonly="readonly"
                ></v-autocomplete>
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
        apiResource: '/enfermeria/valorcampo',
        icon: "mdi-numeric",
        title: "VALOR CAMPO ESCALA",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,

        form: new Form({
            IdValorCampo: null,
            IdCampo: null,
            Descripcion: null,
            Valor: null,
            Idsubescala: null,
        }),
        meta:{
            camposList: [],
            subescalaList: [],
        },
        filteredValorCampo: [],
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

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdValorCampo}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Valor del Campo Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {

          this.$toast("success", "Valor del Campo Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Valor del Campo Eliminado!");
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
    subEscalaChange() {
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.Idsubescala) {
                this.filteredValorCampo = this.meta.camposList.filter(sub => sub.Idsubescala === this.form.Idsubescala);
            } else {
                this.filteredValorCampo = this.meta.camposList;  // Si no hay tipo de área, mostrar todas
            }
        },
    async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaCampos',
                }
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
                this.filteredValorCampo = this.meta.camposList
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

<style>
</style>
