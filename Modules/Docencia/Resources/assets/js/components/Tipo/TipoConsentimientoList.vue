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
                <!-- Desde -->
                <v-col cols="12" sm="12" md="4">
                    <v-text-field dense outlined clearable
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details="auto"
                        :error="form.errors.has('Descripcion')"
                        :error-messages="form.errors.get('Descripcion')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!--v-col cols="12" sm="12" md="4" class="pt-0 mb-1">
                    <CBuscadorMedico @selected="selected" />
                </v-col-->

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
                <!--template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY') }} {{ item?.Hora }}
                </template-->

                <template v-slot:[`item.Activo`]="{ item }" >
                    <v-icon small color="success" v-if="item.Activo">mdi-check</v-icon>
                    <v-icon small color="error" v-else>mdi-check</v-icon>
                </template>

                <!--template v-slot:[`item.UsuarioRevoca`]="{ item }" >
                    {{ item.UsuarioRevoca }}
                </template-->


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
                            <v-list-item @click="clickCrud('edit', item, index)">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <!--v-list-item @click="printConsentimiento(item.IdConsentimiento)">
                                <v-list-item-title class="primary--text">
                                    <v-icon left color="primary"> mdi-printer </v-icon>
                                    Imprimir
                                </v-list-item-title>
                            </v-list-item-->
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

export default {
  components: {

  },

  data() {
    return {
        icon: 'mdi-text-box-check-outline',
        title: 'TIPO CONSENTIMIENTO',
        loading: false,
        apiResource: '/docencia/tipo-consentimiento',

        form: new Form({
            Id: null,
            Descripcion: null,
            Abreviatura: null,
            Activo: null,
        }),

        headers: [
            { text: 'Descripcion', value: 'Descripcion' },
            { text: 'Abreviatura', value: 'Abreviatura' },
            { text: 'Activo', value: 'Activo' },            
            { text: '', value: 'actions', width: 100, align: 'center' },
        ],

        items: [],

        itemsPerPage: 10,
        pageCount: 0,
        page: 1,


        loadingMeta: false,
        isSending: false,

      }
  },

  mounted() {
      this.getData()
      //this.getMeta()        
  },

  

  computed:{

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
              const index = this.items.findIndex(x => x.Id == item.Id)
              this.items.splice(index, 1)
          } else if(action=='edit'){
              const index = this.items.findIndex(x => x.Id == item.Id)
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
