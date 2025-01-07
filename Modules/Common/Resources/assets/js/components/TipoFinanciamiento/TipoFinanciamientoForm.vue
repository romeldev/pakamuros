<template>
    <v-dialog
      v-model="dialog"
      width="850"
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
              <v-card outlined>
                <!--v-card-subtitle>DATOS</v-card-subtitle-->
                <v-card-text>
                  <v-row>
                    <v-col cols="4" sm="3" md="3">
                      <v-text-field
                        v-model="form.IdTipoFinanciamiento"
                        type="number"
                        label="ID"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoFinanciamiento')"
                        :error-messages="form.errors.get('IdTipoFinanciamiento')"
                        dense
                        :readonly="action !='create'"
                        outlined
                      >
                      </v-text-field>
                    </v-col>
                    <v-col cols="8" sm="9" md="9">
                      <v-text-field
                        v-model="form.Descripcion"
                        label="Descripción" :clearable="clearable"
                        :error="form.errors.has('Descripcion')"
                        :error-messages="form.errors.get('Descripcion')"
                        hide-details="auto"
                        dense
                        outlined
                        :readonly="readonly"
                      >
                      </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="12" md="12">
                      <v-select dense outlined
                        :items="meta.generaPago"
                        type="search"
                        label="Estado cuenta"
                        v-model="form.GeneraPago"
                        hide-details
                        :readonly="readonly"
                        :clearable="clearable"
                        :error="form.errors.has('GeneraPago')"
                        :error-messages="form.errors.get('GeneraPago')"
                        append-icon="mdi-information"
                      ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                      <v-checkbox dense hide-details
                        :readonly="readonly"
                        class="custom-checkbox"
                        v-model="form.esOficina"
                        label="¿Es Oficina del Hospital?"
                      ></v-checkbox>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                      <v-checkbox dense hide-details
                        v-model="form.SeIngresPrecios"
                        :readonly="readonly"
                        class="custom-checkbox"
                        label="¿Se ingresa Precios (Tarifario)?"
                      ></v-checkbox>
                    </v-col>
                  </v-row>
                </v-card-text>
              </v-card>
              <v-card outlined class="mt-3">
                <v-card-subtitle class="d-flex py-2">DATOS PARA FARMACIA</v-card-subtitle>
                <v-divider class="my-0"></v-divider>
                <v-card-text>
                    <v-row dense>
                        <v-col cols="12" sm="12" md="6">
                        <v-checkbox dense hide-details
                            :readonly="readonly"
                            class="custom-checkbox"
                            v-model="form.esFuenteFinanciamiento"
                            label="¿Tiene Fuente Financiamiento (IAFA)?"
                        ></v-checkbox>
                        </v-col>
                        <v-col cols="12" sm="12" md="6" >
                        <v-checkbox dense hide-details
                            :readonly="readonly"
                            class="custom-checkbox"
                            v-model="form.EsFarmacia"
                            label="¿Es una Forma Pago (Igual que SISMEDV2)?"
                        ></v-checkbox>
                        </v-col>
                    </v-row>
                    <v-row>
                    <v-col cols="12" sm="5" md="5">
                      <v-select dense outlined
                        :readonly="readonly"
                        :clearable="clearable"
                        :items="meta.tipoConcepto"
                        type="search"
                        label="Tipo Concepto"
                        v-model="form.idTipoConcepto"
                        :error="form.errors.has('idTipoConcepto')"
                        :error-messages="form.errors.get('idTipoConcepto')"
                        hide-details
                      ></v-select>
                    </v-col>
                    <v-col cols="12" sm="7" md="7">
                      <v-checkbox class="mb-0 custom-checkbox" dense hide-details
                        :readonly="readonly"
                        v-model="form.SeImprimeComprobante"
                        label="¿Se imprime Comprobante (Fisicamente)?"
                      ></v-checkbox>
                    </v-col>
                    <v-col cols="12" sm="5" md="5">
                      <v-select dense outlined
                        :readonly="readonly"
                        :clearable="clearable"
                        :items="meta.tipoComprobante"
                        type="search"
                        label="Tipo Comprobante"
                        v-model="form.idCajaTiposComprobante"
                        hide-details
                      ></v-select>
                    </v-col>

                    <v-col cols="12" sm="7" md="7">
                      <v-checkbox @click="usaVentas()" dense
                        :readonly="readonly"
                        class="custom-checkbox" hide-details
                        v-model="form.esSalida"
                        label="¿Se usa la opción VENTAS?"
                      ></v-checkbox>
                    </v-col>

                      <v-col>
                          <v-card outlined>
                              <v-card-subtitle class="d-flex pa-1">TIPO VENTA</v-card-subtitle>
                              <v-divider class="my-0"></v-divider>
                              <v-radio-group v-model="form.tipoVenta" row>
                                  <v-row dense class="d-flex justify-center align-center">
                                    <v-col cols="auto">
                                      <v-radio
                                      :readonly="readonly"
                                      value="D"
                                      class="custom-checkbox"
                                      label="Venta Directa (con IAFA)"
                                      >
                                      </v-radio>
                                  </v-col>
                                  <v-col cols="auto">
                                      <v-radio
                                      :readonly="readonly"
                                      value="N"
                                      class="custom-checkbox"
                                      label="Venta Directa (sin IAFA)"
                                      >
                                      </v-radio>
                                  </v-col>
                                  <v-col cols="auto">
                                      <v-radio
                                      value="P"
                                      class="custom-checkbox"
                                      label="Pre Venta"
                                      :readonly="readonly"
                                      >
                                      </v-radio>
                                  </v-col>
                                  </v-row>
                              </v-radio-group>
                          </v-card>
                      </v-col>
                  </v-row>
                </v-card-text>
              </v-card>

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
      apiResource: '/common/producto-plan',
      icon: "mdi-package",
      title: "PRODUCTO / PLAN",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,

      form: new Form({
        IdTipoFinanciamiento: null,
        Descripcion: null,
        esOficina: null,
        esSalida: null,
        SeIngresPrecios: null,
        EsFarmacia: null,
        idCajaTiposComprobante: null,
        tipoVenta: null,
        SeImprimeComprobante: null,
        esFuenteFinanciamiento: null,
        GeneraPago: null,
        idTipoConcepto: null,
      }),
      meta: {
        GeneraPago: [],
        tipoVenta:[],
        tipoConcepto:[],
        tipoComprobante: [],
        tipoFinanciamiento: [],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },
    computed: {
        readonly() {
            return ['show', 'delete'].includes(this.action)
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

      if(!this.loadedMeta) this.getMeta()
      if(action!='create'){
          try{
              this.loading=true;
              const itemTemp=  JSON.parse(JSON.stringify(item));
              this.form.fill(itemTemp);
          }catch(error){
              this.toast('error', 'No se pudo recuperar la información')
          }finally{
              this.loading=false
          }
      }
    },
    usaVentas(){
      this.form.tipoVenta = this.form.esSalida  ??  false;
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
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdTipoFinanciamiento}`
        const {data} = await this.form.submit(method, url)
        if (this.action == "create") {
          this.$toast("success", "Punto de carga Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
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
        const params = {service: "getMetaTipoFinanciamientoForm"};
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
