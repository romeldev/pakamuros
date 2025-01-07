<template>
    <v-dialog
      v-model="dialog"
      width="800"
      scrollable
      persistent
      :fullscreen="$vuetify.breakpoint.smAndDown"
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
          <v-card-text class="pt-3" ref="form">
              <v-row>
              <v-col cols="4" sm="4" md="3">
                  <v-text-field
                  v-model="form.IdPuntoCarga"
                  type="number"
                  label="ID"
                  hide-details="auto"
                  :error="form.errors.has('IdPuntoCarga')"
                  :error-messages="form.errors.get('IdPuntoCarga')"
                  dense outlined
                  :readonly="action !='create'"
                  >
                  </v-text-field>
              </v-col>

              <v-col cols="8" sm="8" md="9">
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
              <v-col cols="4" sm="4" md="3">
                  <v-text-field
                  label="Tipo punto"
                  hide-details="auto"
                  dense :clearable="clearable"
                  outlined
                  maxlength="1"
                  v-model="form.TipoPunto"
                  :readonly="readonly"
                  >
                  </v-text-field>
              </v-col>
                  <v-col cols="8" sm="8" md="5">
                      <v-autocomplete :loading="loadingMeta" :readonly="readonly" :clearable="clearable" :items="meta.departamentosHospitalOptions"
                          label="Departamento" hide-details="auto" v-model="form.IdDepartamento" dense outlined>
                      </v-autocomplete>
                  </v-col>
                  <v-col cols="12" sm="6" md="4">
                      <v-autocomplete :loading="loadingMeta" :readonly="readonly" :clearable="clearable" :items="_upsDepartamentoOptions" label="UPS"
                          :error="upsMsg ? '' :  form.errors.has('IdUPS')"
                          :error-messages="upsMsg ? 'Seleccione Ups' : form.errors.get('IdUPS')"
                          hide-details="auto" v-model="form.IdUPS" dense outlined>
                      </v-autocomplete>
                  </v-col>

                  <v-col cols="12" sm="6" md="8">
                      <v-autocomplete :loading="loadingMeta" :readonly="readonly" :clearable="clearable" :items="_servicioDepartamento" label="Consultorio"
                          hide-details="auto" v-model="form.idServicio" dense outlined>
                      </v-autocomplete>
                  </v-col>

                  <v-col cols="7" sm="6" md="4">
                      <v-checkbox dense outlined
                          v-model="form.GeneraOrdenMedica"
                          label="Genera Orden Médica" class="custom-checkbox"
                          hide-details="auto" :readonly="readonly"
                          :error="form.errors.has('GeneraOrdenMedica')"
                          :error-messages="form.errors.get('GeneraOrdenMedica')"
                      ></v-checkbox>
                  </v-col>
              </v-row>
              <!--v-row>
              <v-col class="d-flex" cols="12" md="12">
                  <v-select dense outlined
                  clearable
                  :items="meta.upsOptions"
                  type="search"
                  placeholder="Ups"
                  label="Ups"
                  v-model="form.IdUPS"
                  hide-details
                  :disabled="readonly"
                  ></v-select>
              </v-col>
              </v-row>
              <v-row>
              <v-col class="d-flex" cols="12" md="12">
                  <v-autocomplete dense outlined
                  hide-details="auto"
                  label="Servicio"
                  :items="meta.servicioOptions"
                  placeholder="Servicio"
                  v-model="form.idServicio"
                  :disabled="readonly"
                  ></v-autocomplete>
              </v-col>
              </v-row-->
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
      apiResource: '/common/punto-carga',
      icon: "mdi-clipboard-check",
      title: "PUNTO DE CARGA",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,

      upsMsg : false,
      form: new Form({
        IdDepartamento: null,
        IdPuntoCarga: null,
        Descripcion: null,
        IdUPS: null,
        idServicio: null,
        TipoPunto: null,
        GeneraOrdenMedica: false,
      }),
      meta: {
        departamentosHospitalOptions: [],
        upsDepartamentoOptions: [],
        servicioOptions: [],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },
    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return this.action === 'create' || this.action === 'edit';
        },
        _upsDepartamentoOptions() {
        return this.meta.upsDepartamentoOptions.filter(x => x.IdDepartamentosHospital == this.form.IdDepartamento);
        },
        _servicioDepartamento() {
        if (this.form.IdDepartamento) {
            return this.meta.servicioOptions.filter(x => x.IdDepartamentoId == this.form.IdDepartamento);
        }

        },
    },
  methods: {
    async open({ action = "create", item = null }) {
      this.upsMsg = false;
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;

      if(!this.loadedMeta) this.getMeta()
      if(action!='create'){
        try{
          this.loading=true;
          const itemTemp=  JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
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
      this.getMeta();
    },

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdPuntoCarga}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Punto de carga Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          if (this.form.IdUPS) {
            const upsExiste = this.meta.upsDepartamentoOptions.findIndex(x => x.value == this.form.IdUPS)
            if(upsExiste < 0){
              this.upsMsg = true;
              this.$toast("info", "Seleccione Ups de acuerdo al Departamento!!");
              return false;
            }
          }

          this.$toast("success", "Punto de carga Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Punto de carga Eliminado!");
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
    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = {service: "getMetaPuntoCargaForm"};
        const { data } = await this.form.get("/common", { params });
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
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>

