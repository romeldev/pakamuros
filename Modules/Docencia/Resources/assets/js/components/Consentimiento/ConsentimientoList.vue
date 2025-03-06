<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn :disabled="!$canItem('ConsentimientoDC', 'Agregar')" small color="primary" rounded class="ml-3"
              @click="clickCrud()"
            >
              <v-icon left>mdi-plus</v-icon>
              Nuevo
            </v-btn>

        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="px-3">
                <v-col cols="12" sm="12" md="5">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 200px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <!-- Desde -->
                <v-col cols="12" sm="12" md="2">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Desde"
                        v-model="form.FechaInicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-messages="form.errors.get('FechaInicio')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12" sm="12" md="2">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Hasta"
                        v-model="form.FechaFin"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-messages="form.errors.get('FechaFin')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- Estado -->
                <v-col cols="12" sm="12" md="2">
                    <v-select dense outlined multiple
                        :items="autorizacion"
                        label="Autorización"
                        v-model="form.Autorizado"
                        hide-details="auto"
                        :error="form.errors.has('Autorizado')"
                        :error-messages="form.errors.get('Autorizado')"
                        @keyup.enter="getData()"
                    ></v-select>
                </v-col>

                <!--v-col cols="12" sm="12" md="2" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="tiposServicio"
                        label="Tipo Servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="changeTipoServicio()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="12" md="3" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="_especialidades"
                        label="Especialidades"
                        v-model="form.IdEspecialidad"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="changeEspecialidades()"
                    ></v-autocomplete>
                </v-col-->
                <v-col cols="12" sm="12" md="3" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="_servicios"
                        label="Consultorio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="getData()"
                        @keyup.enter="getData()"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12" sm="12" md="4" class="pt-0 mb-1">
                    <!--CBuscadorEmpleado @selected="selected" :label="'Digitador'" /-->
                    <CBuscadorMedico @selected="selected" />

                </v-col>

            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY') }} {{ item?.Hora }}
                </template>

                <template v-slot:[`item.Autorizado`]="{ item }" >
                    <v-icon small color="success" v-if="item.Autorizado">mdi-check</v-icon>
                    <v-icon small color="error" v-else>mdi-check</v-icon>
                </template>

                <template v-slot:[`item.UsuarioRevoca`]="{ item }" >
                    {{ item.UsuarioRevoca }}
                </template>


                <template v-slot:[`item.actions`]="{ item, index }" >

                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                <v-icon>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense class="py-0">
                            
                            <v-list-item @click="clickCrud('show', item, index)" >
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)" v-if="item.IdUsuario == $user().IdEmpleado && !item.FechaRev">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)"  v-if="item.IdUsuario == $user().IdEmpleado">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('revocar', item, index)" v-if="!item.FechaRev && item.IdConsentimiento == ID_DOCENCIA"  ><!-- v-if="$user().IdMedico && !item.FechaRev" -->
                                <v-list-item-title class="amber--text">
                                    <v-icon left color="amber">mdi-text-box-remove-outline</v-icon>
                                    Revocar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="printConsentimiento(item.IdConsentimiento)">
                                <v-list-item-title class="primary--text">
                                    <v-icon left color="primary"> mdi-printer </v-icon>
                                    Imprimir
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'


export default {
  components: {

  },

  data() {
      return {
          icon: 'mdi-text-box-check-outline',
          title: 'CONSENTIMIENTOS',
          loading: false,
          apiResource: '/docencia/consentimiento',

          form: new Form({
              //IdCuenta: null,
              BuscarPor: 'NroCuenta',
              BuscarTexto: null,
              FechaInicio: null,
              FechaFin: this.$moment().format('YYYY-MM-DD'),
              IdEstado: null,
              FormatoManual: 0,
              IdServicio: null,
              IdMedico: null,
              IdTipoServicio: null,
              IdEspecialidad: null,
              Autorizado: null,
              IdMedico: null,

          }),

          autorizacion: [
            {'text': 'Autorizado', 'value' : '1'},
            {'text': 'Desautorizado', 'value' : '0'},
          ],

          headers: [
              { text: 'Cuenta', value: 'Cuenta' },
              { text: 'Fecha', value: 'Fecha' },
              { text: 'Tipo', value: 'TipoConsentimiento.Abreviatura' },
              { text: 'Consultorio', value: 'Servicio' },
              { text: 'Paciente', value: 'Paciente' },
              { text: 'Autorizado', value: 'Autorizado' },
              { text: 'Personal que Registra', value: 'UsuarioRegistra' },
              //{ text: 'Personal que Revoca', value: 'UsuarioRevoca' },
            
              { text: '', value: 'actions', width: 100, align: 'center' },
          ],

          items: [],
          estadoEnviado: 3,

          synchronizing: [],

          itemsPerPage: 25,
          pageCount: 0,
          page: 1,

          filtros: [
              { text: 'Cuenta', value: 'NroCuenta' },
              { text: 'Nro Historia Clínica', value: 'NroHistoria' },
              { text: 'Nro Archivo', value: 'NroArchivo' },
              { text: 'Apellidos y Nombres', value: 'Paciente' },
          ],

          loadingMeta: false,
          meta: {
              servicios: [],
              hisEstados: [],
              tiposServicio: [],
              especialidades: [],
          },
          isSending: false,
          ID_DOCENCIA: 1,

      }
  },

  mounted() {
      this.getData()
      //this.getMeta()        
  },

  

  computed:{
      ...mapState({
          servicios: state => state.repo.maestras.servicios,
          tiposServicio: state => state.repo.maestras.tiposServicios,
          especialidades: state => state.repo.maestras.especialidades,
      }),

      _especialidades(){
          return this.form.IdTipoServicio ? this.especialidades.filter(especialidad => especialidad.IdTipoServicio === this.form.IdTipoServicio) : this.especialidades
      },

      _servicios(){
          return this.servicios.filter(servicio => {
              return (
                  (!this.form.IdTipoServicio || servicio.IdTipoServicio == this.form.IdTipoServicio) &&
                  (!this.form.IdEspecialidad || servicio.IdEspecialidad == this.form.IdEspecialidad)
              );
          })
      },

  },

    methods: {

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', { action, item, index})
        },

        changeTipoServicio(){
            this.form.IdEspecialidad = null
            this.form.IdServicio = null
            this.getData()
        },

        changeEspecialidades(){
            this.form.IdServicio = null
            this.getData()
        },

      updateItem({ action, item }){

          if(action=='create'){
              this.items.unshift(item)
          } else if(action=='delete'){
              const index = this.items.findIndex(x => x.IdConsentimiento == item.IdConsentimiento)
              this.items.splice(index, 1)
          } else if(action=='edit'){
              const index = this.items.findIndex(x => x.IdConsentimiento == item.IdConsentimiento)
              this.items.splice(index, 1, item)
          }
      },

      async getData(resetPage=true) {
          if(resetPage) this.page = 1
          try {
              this.loading = true
              const params = {
                  ...this.form.data(),
                  itemsPerPage: this.itemsPerPage,
                  page: this.page,
              }
              const {data} = await this.form.get(`${this.apiResource}`, {params})
              this.items = data.data
              
              this.pageCount = data.data.length==0? 0: data.meta.last_page
              this.loading = true
          } catch (error) {
              console.log(error)
              this.$toast('error', error.message)
          } finally {
              this.loading = false
          }
      },

      /*async getMeta() {
          try {
              this.loadingMeta = true
              const params = {
                  service: 'getMetaHisList',
              }
              const {data} = await axios.get(`/his/common`, {params})
              this.meta = data
              this.meta.servicios = this.servicios
              this.meta.especialidades = this.especialidades
              this.meta.tiposServicio = this.tiposServicio
              
              this.loadedMeta = true
          } catch (error) {
              console.error(error.message)
              this.$toast('error', 'Error al obtener los datos meta')
          } finally {
              this.loadingMeta = false
          }
      },*/

      selected(IdMedico){
          this.form.IdMedico = IdMedico
          this.getData()
      },
    
      printConsentimiento(IdConsentimiento) {
            window.open(`${this.apiResource}/print/${IdConsentimiento}`, "_blank");
        },

  }
}
</script>

<style scoped>
  .input-prepend >>> .v-input__prepend-outer {
      margin-top: 0px !important;
  }
</style>
