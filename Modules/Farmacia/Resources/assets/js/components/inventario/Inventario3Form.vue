<template>
  <v-dialog v-model="dialog" width="110rem"  scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
    <v-card :loading="loading">
      <v-card-title>
        <v-icon left v-if="icon">{{ icon }}</v-icon>
        {{ title }}

        <v-spacer></v-spacer>
        <v-btn icon @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      
      <v-card-text>
        <v-row>
          <!-- numeroInventario -->
          <v-col cols="12" md="8">
            <v-text-field
              dense
              outlined
              type="text"
              :label="'Nº Inventario'"
              v-model="form.numeroInventario"
              hide-details="auto"
              :error="form.errors.has('numeroInventario')"
              :error-messages="form.errors.get('numeroInventario')"
            ></v-text-field>
          </v-col>
        </v-row> 
          <!-- ALMACEN -->
          <v-row>
              <v-col class="d-flex" cols="12" md="12">
                <v-select
                  :loading="loadingMeta"
                  :items="meta.almacen"
                   v-model="form.idAlmacen"
                  hide-details="auto"
                  :error="form.errors.has('IdAlmacen')"
                  :error-messages="form.errors.get('idAlmacen')"
                  label="Almacén"
                  dense
                  outlined
                >
                </v-select>
              </v-col>
            </v-row> 
               <!-- Fecha de Registro -->
            <!-- <v-col cols="6">
              <v-text-field label="Fecha de Registro" hide-details="auto" dense outlined
                  :disabled="disable.FechaCreacion" :readonly="readonly" v-model="form.FechaCreacion"
                  :loading="form.busy" type="date" :error-messages="form.errors.get('FechaCreacion')">
              </v-text-field>
          </v-col> -->
          <!-- Tipo Inventario -->
          <v-row>
              <v-col class="d-flex" cols="12" md="12">
                <v-select
                  :loading="loadingMeta"
                  :items="meta.tipoInventario"
                   v-model="form.idTipoInventario"
                  hide-details="auto"
                  :error="form.errors.has('idTipoInventario')"
                  :error-messages="form.errors.get('idTipoInventario')"
                  label="Tipo Inventario"
                  dense
                  outlined
                >
                </v-select>
              </v-col>
            </v-row>
                 <!-- ESTADO -->
                 <v-row>
                  <v-col class="d-flex" cols="12" md="12">
                    <v-select
                      :loading="loadingMeta"
                      :items="meta.estadoInventario"
                       v-model="form.idEstadoInventario"
                      hide-details="auto"
                      :error="form.errors.has('idEstadoInventario')"
                      :error-messages="form.errors.get('idEstadoInventario')"
                      label="Estado"
                      dense
                      outlined
                    >
                    </v-select>
                  </v-col>
                </v-row>  
          
              <v-col cols="12">
                  <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                      :readonly="readonly || disable.DetallesCant" :perPage="-1">

                      <template #DocumentoNumero="{ item }">
                          <span style="font-size: 0.7rem;">{{ item.DocumentoNumero }}</span>
                      </template>

                      <template #FechaDocumento="{ item }">
                          <span style="font-size: 0.7rem;">{{ item.FechaDocumento }}</span>
                      </template>

                      <template #AlmacenOrigen="{ item }">
                          <span style="font-size: 0.7rem;">{{ item.AlmacenOrigen }}</span>
                          <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.IdAlmacenOrigen`)" />
                      </template>

                      <template #nro="{ index }">
                          {{ index + 1 }}
                      </template>

                      <template #Nombre="{ item, index }">
                          <span>
                              <strong class="primary--text">({{ item.Item ?? index + 1 }})
                              </strong> {{ item.Nombre }}
                          </span><br>
                          <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)" />
                          <!-- <v-text-field dense hide-details="auto" class="rm-inputline" readonly
                              :error-messages="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)"
                              v-model="item.Nombre">
                          </v-text-field> -->
                      </template>

                      <template #TipoSalidaBienInsumo="{ item }">
                          <v-select dense hide-details="auto" class="rm-inputline" :background-color="detailsColor"
                              :items="meta['tiposSalida'] || []" v-model="item.IdTipoSalidaBienInsumo"
                              :readonly="disableDetails || readonly">
                          </v-select>
                      </template>

                      <template #Lote="{ item }">
                          <v-text-field dense hide-details="auto" class="rm-inputline"
                              :background-color="detailsColor" v-model="item.Lote"
                              :readonly="disableDetails || readonly">
                          </v-text-field>
                      </template>

                      <template #FechaVencimiento="{ item }">
                          <v-text-field dense hide-details="auto" class="rm-inputline"
                              :background-color="detailsColor" v-model="item.FechaVencimiento"
                              :readonly="disableDetails || readonly" type="date">
                          </v-text-field>
                      </template>

                      <template #RegistroSanitario="{ item }">
                          <v-text-field dense hide-details="auto" class="rm-inputline"
                              :background-color="detailsColor" v-model="item.RegistroSanitario"
                              :readonly="disableDetails || readonly">
                          </v-text-field>
                      </template>

                      <template #Cantidad="{ item }">
                          <v-text-field dense v-mask="'############'" hide-details="auto" class="rm-inputline"
                              :background-color="detailsColor" v-model="item.Cantidad" @keyup="changeItemDetail(item)"
                              :readonly="disable.DetallesCant || readonly">
                          </v-text-field>
                      </template>
                      <template #Precio="{ item }">
                          <v-text-field dense hide-details="auto" class="rm-inputline" type="number"
                              v-model="item.Precio" @keyup="changeItemDetail(item)"
                              :readonly="disable.DetallesCant || readonly">
                          </v-text-field>
                      </template>

                      <template #actions="{ item }">
                          <v-btn icon @click="removeDetail(item.idx_xyz)" x-small :disable="readonly">
                              <v-icon color="error">mdi-delete</v-icon>
                          </v-btn>
                      </template>
                  </CSlimDataTable>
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
          >Guardar</v-btn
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

import { mapActions, mapState } from "vuex";

export default {
  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "Gestión - INVENTARIOS",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,     
      form: new Form({
        idInventario: null,
        idAlmacen: null,
        numeroInventario: null,
        FechaCierre: null,
        FechaCreacion: null,
        FechaModificacion: null,
        idEstadoInventario: null,
        idUsuario: null,
        idTipoInventario: null,
      //  FechaCreacion: null,
        // FechaModificacion: null,
        // idEstadoInventario: null,
        // idUsuario: null,
        // idTipoInventario: null
      }),
      meta: {
        //TipoSubsector: [],
        almacen:[],
        tipoInventario:[],
        estadoInventario:[],
       
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
      // almacen:[],
      // tipoInventario:[],
      //   estadoInventario:[],
   //   provincias_new:[],
   //   distritos_new:[]
    };
  },
  respHeaders() {
            let headers = [
                { text: "Código.", value: "codigo", sortable: false, "width": "5rem" },
                { text: "NombreProducto.", value: "descripcion", sortable: false, "width": "5rem" },
                { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "Total", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "24px" }
            ];
            if (this.action !== 'create') {
                return headers.filter(x => !['FechaDocumento', 'AlmacenOrigen', 'actions'].includes(x.value));
            }
            if (this.disable.DetallesHeaderAdd) {
                return headers.filter(x => !['DocumentoNumero', 'FechaDocumento', 'AlmacenOrigen'].includes(x.value));
            }
            return headers;
        },
  methods: {
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      
      if(!this.loadedMeta) await this.getMeta()

      if(action!=='create'){
       const itemTmp = JSON.parse(JSON.stringify(item));
        this.form.fill(itemTmp)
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
            ? `/farmacia/inventario`
            : `/farmacia/inventario/${this.form.idInventario}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {
          this.$toast("success", "Establecimiento Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Establecimiento Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Establecimiento Eliminado!");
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
            // this.action = null
            // this.item = null
            // this.index = null
            this.dialog = false

        },

    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = {service: "getMetaSelectForm" };
        const { data } = await this.form.get('/farmacia/common', { params });
        // this.meta = data;
        console.log(data);
        if (data.almacen.length > 0) {
          data.almacen.forEach(element => {
            this.meta.almacen.push({
              'text': element.text,
              'value': element.value
            })
          });
        }

        if (data.tipoInventario.length > 0) {
          data.tipoInventario.forEach(element => {
            this.meta.tipoInventario.push({
              'text': element.text,
              'value': element.value
            })
          });
        }
        
        if (data.estadoInventario.length > 0) {
          data.estadoInventario.forEach(element => {
            this.meta.estadoInventario.push({
              'text': element.text,
              'value': element.value
            })
          });
        }
       
        
      // this.meta = data.data
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },



  }
};
</script>

<style>
</style>
