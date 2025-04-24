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
                  <v-col cols="4" sm="4" md="4">
                      <v-text-field
                      v-model="form.IdFuenteFinanciamiento"
                      type="number"
                      label="ID"
                      hide-details="auto"
                      :error="form.errors.has('IdFuenteFinanciamiento')"
                      :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                      dense
                      :readonly="action !='create'"
                      outlined
                      >
                      </v-text-field>
                  </v-col>


                  <v-col cols="8" sm="8" md="8">
                      <v-select dense outlined
                          :items="tipoFinanciador"
                          @change="devuelveCodigoFinanciador($event)"
                          type="search"
                          label="Tipo Financiador"
                          v-model="form.idTipoFinanciador"
                          hide-details
                          :readonly="readonly"
                          :clearable="clearable"
                          :error="form.errors.has('idTipoFinanciador')"
                          :error-messages="form.errors.get('idTipoFinanciador')"
                      ></v-select>
                  </v-col>
                  <v-col cols="4" sm="4" md="4">
                      <v-text-field
                          v-model="form.codigo"
                          label="Código" :clearable="clearableCOD"
                          :error="form.errors.has('codigo')"
                          :error-messages="msgAlert.ruc ? msgAlert.ruc : form.errors.get('codigo')"
                          hide-details="auto"
                          dense
                          outlined
                          :readonly="readonlyCodigo"
                      >
                      </v-text-field>
                  </v-col>

                  <v-col cols="8" sm="8" md="8">
                      <v-text-field
                      v-model="form.Descripcion"
                      label="Fuente Financiamiento/IAFA"
                      :error="form.errors.has('Descripcion')"
                      :error-messages="form.errors.get('Descripcion')"
                      hide-details="auto"
                      dense :clearable="clearable"
                      outlined
                      :readonly="readonly"
                      >
                      </v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="6">
                      <v-select dense outlined
                      :items="tipoConcepto"
                      type="search"
                      label="Tipo Concepto Farmacia (Form. ICI)"
                      v-model="form.idTipoConceptoFarmacia"
                      hide-details
                      :readonly="readonly"
                          :clearable="clearable"
                      :error="form.errors.has('idTipoConceptoFarmacia')"
                      :error-messages="form.errors.get('idTipoConceptoFarmacia')"
                      ></v-select>
                  </v-col >
                  <v-col cols="12" sm="6" md="6">
                      <v-select dense outlined
                      :items="meta.utilizadoEn"
                      type="search"
                      label="Utilizado En"
                      v-model="form.UtilizadoEn"
                      hide-details
                      :readonly="readonly"
                          :clearable="clearable"
                      :error="form.errors.has('UtilizadoEn')"
                      :error-messages="form.errors.get('UtilizadoEn')"
                      ></v-select>
                  </v-col>
                  <v-col cols="12" sm="6" md="6">
                      <v-select dense outlined
                      :items="meta.areaTramitaSeguro"
                      type="search"
                      label="Area Tramita Seguro (Reembolso)"
                      v-model="form.idAreaTramitaSeguros"
                      hide-details
                      :readonly="readonly"
                          :clearable="clearable"
                      :error="form.errors.has('idAreaTramitaSeguros')"
                      :error-messages="form.errors.get('idAreaTramitaSeguros')"
                      ></v-select>
                  </v-col >
                  <v-col cols="12" sm="6" md="6">
                      <v-checkbox dense hide-details="auto"
                          :readonly="readonly" class="custom-checkbox"
                          v-model="form.EsUsadoEnCaja"
                          label="Usado en CAJA (pacientes Externos)"
                      ></v-checkbox>
                  </v-col>
                  <v-col cols="6" sm="6" md="6">
                      <v-text-field
                      v-model="form.CodigoFuenteFinanciamientoSEM"
                      label="Código Sistema SEM"
                      :error="form.errors.has('CodigoFuenteFinanciamientoSEM')"
                      :error-messages="form.errors.get('CodigoFuenteFinanciamientoSEM')"
                      hide-details="auto"
                      dense :clearable="clearable"
                      outlined
                      maxlength="1"
                      :readonly="readonly"
                      >
                      </v-text-field>
                  </v-col>

                  <v-col cols="6" sm="6" md="6">
                    <v-select
                      v-model="form.CodigoHIS"
                      :items="meta.financiadoresHis"
                      label="Fiananciador His"
                      :error="form.errors.has('CodigoHIS')"
                      :error-messages="form.errors.get('CodigoHIS')"
                      hide-details="auto"
                      dense
                      outlined 
                      :readonly="readonly"
                      >
                    </v-select>
                  </v-col >

                  <v-col cols="12">
                    <v-switch dense inset
                        class="custom-checkbox m-0 ml-2"
                        label="Activo"
                        v-model="form.esActivo"
                        hide-details="auto"
                        :error="form.errors.has('esActivo')"
                        :error-messages="form.errors.get('esActivo')"
                    ></v-switch>
                </v-col>

                  <!-- TARIFARIO  -->
                  <v-col cols="12" sm="12" md="12">
                      <v-card outlined>
                          <v-card-subtitle class="d-flex py-2">TARIFARIO</v-card-subtitle>
                          <v-divider class="my-0"></v-divider>
                          <v-card-text>
                              <v-row dense>
                                  <v-col cols="10" sm="10" md="10">
                                      <v-autocomplete dense outlined
                                          label="Tipo Financiamiento"
                                          clearable
                                          :items="meta.tipoFinanciamiento"
                                          v-model="tarifa"
                                          :disabled="readonly"
                                          :error="form.errors.has('idAreaTramitaSeguros')"
                                          :error-messages=" msgAlert.tarifario ? msgAlert.tarifario : form.errors.get('idAreaTramitaSeguros')"
                                      ></v-autocomplete>
                                  </v-col >
                                  <v-col class="text-left" cols="2" sm="2" md="2">
                                      <v-btn
                                          @click="addTarifas()"
                                          :disabled="readonly"
                                          fab dark x-small color="primary"
                                      >
                                      <v-icon>mdi-plus</v-icon>
                                      </v-btn>
                                  </v-col>

                                  <v-col class="mt-n6" width="90%" cols="12" sm="12" md="12">
                                      <v-simple-table dense :loading="loading" class="elevation-2 rounded">
                                          <template v-slot:default>
                                              <thead>
                                                  <tr>
                                                      <th class="text-center">
                                                          ID
                                                      </th>
                                                      <th class="text-center">
                                                          PRODUCTO / PLAN
                                                      </th>
                                                      <th class="text-center" width="20px">Acciones</th>
                                                  </tr>
                                              </thead>
                                              <tbody>
                                                  <tr v-for="(t, index) in form.tarifas" :key="index">
                                                  <td class="text-center">{{t.value}}</td>
                                                  <td class="text-center">{{t.text }}</td>
                                                  <td class="text-center"><v-btn x-small
                                                          @click="eliminarTarifa(t.value)"
                                                          :disabled="readonly"
                                                          text
                                                      >
                                                      <v-icon small color="error">mdi-delete</v-icon>
                                                      </v-btn>
                                                  </td>
                                                  </tr>
                                              </tbody>
                                          </template>
                                      </v-simple-table>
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
      apiResource: '/common/fuente-financiamiento',
      icon: "mdi-cash-multiple",
      title: "FUENTE DE FINANCIAMIENTO",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      newTarifa: [],
      msgAlert: {
        ruc: null,
        tarifario: null
      },
      form: new Form({
        IdFuenteFinanciamiento: null,
        Descripcion: null,
        IdTipoFinanciamiento: null,
        idTipoConceptoFarmacia: null,
        UtilizadoEn: null,
        CodigoFuenteFinanciamientoSEM: null,
        idAreaTramitaSeguros: null,
        EsUsadoEnCaja: null,
        CodigoHIS: null,
        idTipoFinanciador: null,
        codigo: null,
        tarifas: [],
        modificaTarifario: false,
        esActivo: true,
      }),
      meta: {

        areaTramitaSeguro: [],
        utilizadoEn: [],
        areaTramitaSeguro: [],
        tipoFinanciamiento: [],
        financiadoresHis: [],
      },
      tipoFinanciador: [],
      tipoConcepto: [],

      tarifa: null,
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
        clearableCOD() {
            return this.form.idTipoFinanciador != 2
                ? false
                : ['create', 'edit'].includes(this.action);
        },

        readonlyCodigo() {
        return this.form.idTipoFinanciador == 2 ? false : true;
        }
    },

  methods: {
    async open({ action = "create", item = null, meta = null }) {

      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      this.tipoFinanciador = meta.tipoFinanciador;
      this.tipoConcepto = meta.tipoConcepto;
      this.msgAlert.ruc = null;
      this.msgAlert.tarifario = null;

      if (!this.loadedMeta) await this.getMeta()
      if (action != 'create') {
        try {
          this.loading = true;
          const itemTemp = JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
          // formato para vizualizar las tarifas
          this.newTarifa = item.tarifas.map(element => {
            const tarifaData = this.meta.tipoFinanciamiento.find(e => e.value == element.idTipoFinanciamiento);
            return {
              "value": tarifaData.value,
              "text": tarifaData.text
            };
          });
          this.form.tarifas = this.newTarifa;

        } catch (error) {
          this.toast('error', 'No se pudo recuperar la información')
        } finally {
          this.loading = false
        }
      }
    },

    devuelveCodigoFinanciador($event) {
      if ($event) {
        const financiador = this.tipoFinanciador.find((element) => element.value == $event);
        this.form.codigo = financiador.codigo;
      } else {
        this.form.codigo = null;
      }

    },

    addTarifas() {

      if (this.tarifa) {
        // verifico que el registro no exista
        const existe = this.form.tarifas.findIndex(x => x.value == this.tarifa)
        if (existe >= 0) {
          this.$toast("info", "Tarifa ya registrada")
          return
        }

        const tarifaData = this.meta.tipoFinanciamiento.find(element => element.value == this.tarifa)
        this.form.tarifas.push(tarifaData)
        this.form.modificaTarifario = true
        this.tarifa = null
        this.msgAlert.ruc = null
        this.msgAlert.tarifario = null
      }

    },
    validarRuc: (ruc) => {

      if (!(ruc >= 1e10 && ruc < 11e9
        || ruc >= 15e9 && ruc < 18e9
        || ruc >= 2e10 && ruc < 21e9))
        return false;

      for (var suma = -(ruc % 10 < 2), i = 0; i < 11; i++, ruc = ruc / 10 | 0)
        suma += (ruc % 10) * (i % 7 + (i / 7 | 0) + 1);
      return suma % 11 === 0;

    },

    eliminarTarifa(id) {
      const index = this.form.tarifas.findIndex(x => x.value == id)
      this.form.tarifas.splice(index, 1)
      this.form.modificaTarifario = true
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
        //validar formato de ruc
        if (this.form.idTipoFinanciador == 2) {
          const esvalido = this.validarRuc(this.form.codigo);
          if (!esvalido) {
            this.msgAlert.ruc = 'Formato de RUC inválido';
            this.$toast("info", "Formato de RUC inválido");
            return
          }

        }
        //valido si existe tarifario
        if (this.form.tarifas.length == 0) {
          this.msgAlert.tarifario = 'Debe registrar al menos un tarifario';
          this.$toast("info", "Debe registrar al menos un tarifario");
          return;
        }
        this.saving = true;
        this.form.clear();
        this.msgRuc == null;
        const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
        const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdFuenteFinanciamiento}`
        const { data } = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Fuente de financieamiento Registrado!");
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

    closeForm() {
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
        const params = { service: "getMetaFuenteFinanciamientoForm" };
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
