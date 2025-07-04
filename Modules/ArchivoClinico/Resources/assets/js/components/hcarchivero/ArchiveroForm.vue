<template>
  <v-dialog
    v-model="dialog"
    width="700"
    scrollable
    persistent    
    :fullscreen="$vuetify.breakpoint.smAndDown"
  >
    <v-card> <!--:loading="loading"-->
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
        <v-row dense>
          <v-col cols="12">
            <v-card outlined>
              <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                <b>Asignación de Servicios</b>
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text>
                <v-row dense>
                  <v-col cols="12">        
                    <v-autocomplete dense outlined
                      :items = "empleados"
                      v-model="form.IdEmpleado"
                      label="Archivero (Apellidos y Nombres)"
                      @keyup.enter="handleInput($event)"
                      hide-details="auto"
                      :error="form.errors.has('IdEmpleado')"
                      :readonly="readonly"
                      :clearable="clearable"
                      @change="selectEmpleado()"
                      ></v-autocomplete>
                  </v-col>

                  <v-col cols="8" sm="10">
                    <v-autocomplete dense outlined
                      :items = "meta.tipoServicioOptions"
                      v-model="form.IdTipoServicio"
                      label="Tipo Servicio"
                      hide-details="auto"
                      :readonly="readonly"
                      :clearable="clearable"
                      :error="form.errors.has('IdTipoServicio')"
                      :disabled="form.check || action=='delete'"
                    ></v-autocomplete>
                  </v-col>

                  <v-col cols="auto">
                    <v-checkbox
                      v-model="form.check"
                      label="Todos" class="custom-checkbox mt-1"
                      hide-details="auto"
                      :readonly="readonly"
                    ></v-checkbox>      
                  </v-col>

                  <v-col cols="10">        
                    <v-autocomplete dense outlined
                      label="Servicios"
                      v-model="form.IdServicio"
                      :items = "_servicios"
                      multiple
                      chips
                      deletable-chips
                      hide-details="auto"
                      :readonly="readonly"
                      :clearable="clearable"
                      :error="form.errors.has('IdServicio')"
                      :disabled="form.check || action=='delete'"
                    ></v-autocomplete>
                  </v-col>

                  <v-col cols="auto">
                    <v-btn style="width: 28px; height: 28px;" fab dark color="primary" class="ml-1 mt-1"  
                      @click="addServicio()" 
                      :disabled="_servicios.length == 0 || readonly"
                      :loading="saving"
                    >
                      <v-icon size="20"> mdi-plus </v-icon>
                    </v-btn>      
                  </v-col>

                </v-row>
              </v-card-text>
            </v-card>
          </v-col>
          <v-col cols="12" v-if="clearable">
            <v-text-field
              v-model="form.NombreServicio"
              label="Búsqueda por Servicio"
              hide-details="auto"
              dense outlined 
              append-icon="mdi-magnify"
              @keyup.enter="getData()"
            >
            </v-text-field>
          </v-col>
          <v-col cols="12">
            <v-data-table class="mt-2 mb-2 elevation-2 rounded" 
              :headers="headers" 
              :items="items" 
              :loading="loading" 
              disable-sort disable-filtering
              hide-default-footer :items-per-page="itemsPerPage" dense density="compact">
                <template v-slot:[`item.actions`]="{ item }">
                  <v-btn :disabled="readonly" fab x-small text @click="deleteServicio(item.IdArchivero,item.IdServicio)">
                    <v-icon color="error"> mdi-delete </v-icon>
                  </v-btn>
                </template>
            </v-data-table>
          </v-col>
          <v-col cols="12" sm="2" md="2">
            <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                    hide-details="auto" @change="getData()"></v-select>
          </v-col>
          <v-col cols="12" sm="10" md="10">
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="7"
                @input="getData(false)">
            </v-pagination>
          </v-col>
        </v-row>        
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="error"
          @click="delteArchivador()"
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
import { mapActions } from "vuex";
export default {
  data() {
    return {
      apiResource: '/archivoclinico/archivero-hc',
      icon: "mdi-account-box",
      title: "REGISTRO - ARCHIVERO",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,  

      empleados : [],
      archiveroServicios: [],
      form: new Form({
        check: false,
        IdTipoServicio: false,
        deleteArchivero: false,
        NombreServicio: null,
        IdArchivero: null,
        IdEmpleado: null,
        IdServicio: [],
      }),
      items: [],
      meta: {
        servicioOptions: [],
        tipoServicioOptions: [],
      },
      headers: [
        /*{ text: "ID", value: "IdArchivero" },*/
        { text: "Servicio", value: "servicioNombre"},
        { text: "Acciones", value: "actions", width: 100, align: "center" },
      ],
      page: 1,
      pageCount: 0,
      itemsPerPage: 10,
      pageOptions: [10, 25, 50, 100],

      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },
  computed: {
        readonly() {
            return !['create', 'edit'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action) && !this.identidadConsultada
        },
    _servicios(){
      return this.meta.servicioOptions.filter(x =>
        (!this.form.IdTipoServicio || x.IdTipoServicio == this.form.IdTipoServicio) &&
        !this.archiveroServicios.some(y => y.IdServicio == x.value)
      );
    },
  },
  methods: {

    ...mapActions({
      fetchCommon: "archivo/config/FETCH_TO_COMMON",
    }),

    async open({ action = "create", item = null }) {
      this.form.clear()
      this.form.reset()
      this.dialog = true
      this.action = action
      this.limpiarPaginacion()
      this.empleados = []
      this.archiveroServicios = []
      if(!this.loadedMeta) await this.getMeta()

      if(action!='create'){
        try{                    
          this.loading=true;
          const itemTemp=  JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
          this.empleados = [{ // asignamos el archivero seleccionado
            "value": item.empleado.IdEmpleado,
            "text": item.empleado.ApellidoPaterno+' '+item.empleado.ApellidoMaterno+' '+item.empleado.Nombres,
            "ApellidoPaterno": item.empleado.ApellidoPaterno,
            "ApellidoMaterno": item.empleado.ApellidoMaterno,
            "Nombres": item.empleado.Nombres
          }]
          this.form.IdEmpleado = item.empleado.IdEmpleado
          await this.getData();
          await this.serviciosAsignados();
        }catch(error){
          this.toast('error', 'No se pudo recuperar la informacion!!.')
        }finally{
          this.loading=false
        }
      }
      
    },

    close() {
      if (this.action == 'create' && this.form.IdEmpleado) {
        this.$emit("submited", {
          action: this.action,
          item: this.form,
        });
      }
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;
    }, 
    
    limpiarPaginacion(){
      this.items      = []
      this.page       = 1
      this.pageCount  = 0
    },

    limpiarRegistro(){
      this.form.IdTipoServicio  = null
      this.form.IdServicio      = []
      this.form.check           = false
    },

    mounted() {
      this.getMeta();
    },

    selectEmpleado(){
      if (this.form.IdEmpleado)this.getData()
      else this.limpiarPaginacion()
    },

    async addServicio(){
      try {
        this.saving = true
        const params = {
          ...this.form,
        }
        const { data } = await this.form.post(this.apiResource, {params});
        if (this.form.check) {
          data.forEach(element => {
            this.archiveroServicios.push({"IdServicio":element.IdServicio})
          });
          await this.getData()
        }else{
          data.forEach(element => {
            this.items.unshift(element);
            this.archiveroServicios.push({"IdServicio":element.IdServicio})
          });
        }
        this.limpiarRegistro();
        this.$toast('success',`Se registro ${data.length} servicios!!`);
      }
      catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      }
      finally{
        this.saving = false
      }
    },

    async deleteServicio(IdArchivero, IdServicio){

      this.form.deleteArchivero       = false
      this.form.IdArchivero           = IdArchivero
      const url                       = `${this.apiResource}/${IdArchivero}`
      try {
        await this.form.submit('DELETE', url)
                                      // eliminno de la lista de servicios
        const index                     = this.items.findIndex(x => x.IdArchivero==IdArchivero)
        this.items.splice(index, 1)
                                        // elimino los servicios asignados al archivador que se filtra en el select
        const index2                    = this.archiveroServicios.findIndex(x => x.IdServicio==IdServicio)
        this.archiveroServicios.splice(index2, 1)
        this.$toast('info',`Servicio eliminado!!`);
        if (this.items.length ==  0) {
          if(this.pageCount != 1){
            this.getData()
            return false
          }
          this.action = 'delete'
          this.$emit("submited", {
            action: this.action,
            item: this.form,
          });
          this.closeForm();
        }
        
      } catch (error) {
        this.$toast('error', error.message)
      }
      
    },

    async delteArchivador(){

      this.saving = true
      this.form.deleteArchivero   = true
      const url                   = `${this.apiResource}/${this.form.IdEmpleado}`
      try {
        const {data} = await this.form.submit('DELETE', url)
        this.$toast('info',`Archivador eliminado!!`);
        this.$emit("submited", {
          action: this.action,
          item: this.form,
        });
        this.closeForm();
      } catch (error) {
        this.$toast('error', error.message)
      }finally{
        this.saving = false
      }
      
    },

    closeForm(){
        this.form.clear()
        this.form.reset()
        this.action = null
        this.item   = null
        this.index  = null
        this.dialog = false
    }, 
    
    async handleInput(event){
      const { data } = await axios.post("/archivoclinico/empleado-busq", {
        data : event.target.value
      });
      this.empleados = data;
    },

    async getData(resetPage=true) {
      if(resetPage) this.page = 1
      try {
        this.loading = true;
        this.form.clear();
        const params = {
          'IdEmpleado': this.form.IdEmpleado,
          'NombreServicio': this.form.NombreServicio,
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/archivoclinico/archivero-servicio", {
          params,
        });
        this.items = data.data;
        this.totalItems = data.meta.total;        
        this.pageCount = data.meta.last_page;
       
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loading = false;
      }
    },
    async serviciosAsignados() {
      try {
        this.loadingMeta = true;
        const params = {
          'IdEmpleado': this.form.IdEmpleado,
        };
        const { data } = await this.form.get("/archivoclinico/archivero-servicio-all", {
          params,
        });
        this.archiveroServicios = data;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },
    async getMeta() {
      try {
        this.loadingMeta = true;
        const { data } = await this.fetchCommon('getMetaArchiveroHCForm');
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
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>
