<template>
    <v-card :loading="loading" class="elevation-0">
      <v-card-subtitle >
        <fieldset>
            <legend>
                <v-row dense>
                    <v-col>
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            ATENCIONES HISEADAS
                        </v-chip>
                    </v-col>
                </v-row>
            </legend>
            <v-row dense>
            <!-- IdMedico -->
            <v-col cols="12" sm="12" md="4">
                <v-autocomplete
                outlined
                dense clearable
                :items="_medicos"
                v-model="form.IdMedico"
                label="Profesional de la Salud"
                hide-details="auto"
                :error="form.errors.has('IdMedico')"
                :error-messages="form.errors.get('IdMedico')"
                ></v-autocomplete>
            </v-col>
            <!-- Fecha -->
            <v-col cols="12" sm="12" md="2">
                <v-text-field
                outlined
                dense clearable
                type="date"
                v-model="form.Fecha"
                label="Fecha"
                hide-details="auto"
                @keyup.enter="getProgramacion"
                :error="form.errors.has('Fecha')"
                :error-messages="form.errors.get('Fecha')"
                >
              </v-text-field>
            </v-col>
            <!-- Programaciones -->
            <v-col cols="12" sm="12" md="4">
                <v-autocomplete
                outlined
                dense clearable
                :items="programaciones"
                v-model="form.IdProgramacion"
                label="Programación"
                hide-details="auto"
                :error="form.errors.has('IdProgramacion')"
                :error-messages="form.errors.get('IdProgramacion')"
                :loading="loadingProgramacion"
                ></v-autocomplete>
            </v-col>
            <v-col cols="2" sm="2" md="2">
              <v-btn color="primary" small fab
                :disabled="loadingProgramacion" 
                @click="getData()">
                      <v-icon>mdi-magnify</v-icon>
              </v-btn>
            </v-col>
        </v-row>
        </fieldset>
      </v-card-subtitle>
      <v-card-text>
        <v-row>
          <v-col cols="12" sm="12" md="12">
            <v-data-table :headers="headers" :items="items" disable-sort disable-filtering
                          hide-default-footer :items-per-page="itemsPerPage" density="compact" class="mt-2 elevation-2 rounded">

                <template v-slot:[`item.FechaIngreso`]="{ item }">
                  {{ $moment(item.FechaIngreso).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.FechaCrea`]="{ item }">
                  {{ $moment(item.FechaCrea).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.Estado.Color"
                    >{{item.Estado.Descripcion}}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="!isSigned" @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>

            </v-data-table>
          </v-col>
          <v-col v-if="items.length > 0" cols="12" sm="2" md="2">
            <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Items por página"
                hide-details="auto" @change="getData()">
            </v-select>
          </v-col>
          <v-col v-if="items.length > 0" cols="12" sm="10" md="8">
              <v-pagination v-model="page" :length="pageCount" total-visible="7"
                      @input="getData(false)">
              </v-pagination>
              
          </v-col>
          <v-col v-if="items.length > 0" cols="12" sm="12" md="2" class="text-right">
            <v-btn v-if="!isSigned" @click="deleteProgramacionHis()"
                :loading="deleting"
                color="red"  
                class="mb-2 text-white"
            >
              <v-icon left>mdi-delete-empty</v-icon>
                Eliminar Hoja His
            </v-btn>
            <BtnFormatoFirmar title="Hoja His"
                              :item="item"
                              url="hoja-his"
                              :px=445
                              :py=52
                              :disabled="deleting"
                              @submited="submited"/>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import BtnFormatoFirmar from "./Common/BtnFormatoFirmar.vue";

export default {

  components:{
    BtnFormatoFirmar
  },

  data() {
    return {
      icon: "mdi-clipboard-account",

      headers: [
        { text: "N° Cuenta", value: "IdAtencion" },
        { text: "Paciente", value: "Paciente" },
        { text: "N° Historia", value: "NroDocumento" },
        { text: "Edad", value: "Edad" },
        { text: "Fecha Ingreso", value: "FechaIngreso" },
        { text: "Usuario", value: "UsuarioCrea" },
        { text: "Fecha Registro", value: "FechaCrea" },
        { text: "Estado", value: "Estado", align: "center"},
        { text: "Acciones", value: "actions", width: 100, align: "center" },
      ],

      items: [],
      page: 1,
      pageCount: 0,
      itemsPerPage: 10,
      pageOptions: [10, 25, 50, 100],

      form: new Form({
        IdMedico: null,
        IdProgramacion: null,
        Fecha: this.$moment().format("YYYY-MM-DD"),
      }),

      meta: {
        medicos: [],
        servicios: [],
      },
      loadingProgramacion: false,
      loading: false,
      deleting: false,

      programaciones: [],

      consultoriosProgramacion: [],

    };
  },

  created() {
    this.autoSelectMedico()
  },

  computed:{

    ...mapState({
      medicos: state => state.repo.maestras.medicos,
      servicios: state => state.repo.maestras.servicios,
    }),

    _servicios(){
      return this.servicios.filter(servicio => servicio.IdTipoServicio == 1 && this.consultoriosProgramacion?.includes(servicio.value))
    },

    _medicos(){
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico)return this.medicos.filter(medico => medico.value == IdMedico)
      return this.medicos
    },

    item(){
      return this.items[0]
    },

    isSigned(){
      return this.item.Doc?.IsSigned || false
    }

  },

  methods: {

    clickCrud(action='create', item=null) {
      this.$emit('click:crud', {action, item})
    },


    autoSelectMedico() {
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico) this.form.IdMedico = IdMedico
    },

    async getData(resetPage=true){
      if(resetPage) this.page = 1
      try{
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/his/atenciones-his",{ params });
        this.items = data.data
        this.totalItems = data.meta.total;        
        this.pageCount = data.meta.last_page;
        if(data.data.length == 0) this.$toast('info', 'Sin resultados')
      }catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        //this.loadingMeta = false;
        this.loading = false;
      }
    },

    updateItem({action, item}){
      if(action=='edit'){                            
      } else if(action=='delete'){
          const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
          this.items.splice(index, 1)
      }else{
          this.getData()
      }
    },

    async getProgramacion(){
      try {
        this.loadingProgramacion = true
        this.programaciones = []
        this.items = []
        const params = {
          ...this.form.data()
        }
        const {data} = await this.form.get("/his/medico/programacion",{ params })
        
        this.programaciones = data.data
        if(data?.data.length == 1)this.form.IdProgramacion = data.data[0].value       
        
      } catch (error) {
        this.$toast("error", error.message);
      } finally{
        this.loadingProgramacion = false
      }
    },

    async deleteProgramacionHis() {
      try {
        this.deleting = true
        const { data } = await axios.delete(`/his/delete/${this.form.IdProgramacion}`)
        if(data.success){
          this.$toast("success", data.message);
          this.items = []
        }else this.$toast("info", data.message);
        
      } catch (error) {
        if(error.response?.status === 422) {
            const errors = error.response.data.errors.message
            const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
            this.$toast('error', `<ul>${lis}</ul>`)
        }else console.error(error.message)
      } finally {
        this.deleting = false;
      }
    },

    submited(item){
      //console.log('firma::::'+JSON.stringify(item));
      /*const data = this.$refs.dataTable.records
      const index = data.findIndex(x => x.id==item.id)
      if(index >=0 ){
          let updatedItem = { ...item };
          this.$set(this.$refs.dataTable.records, index, updatedItem);
      }
      else this.$toast('error', 'No se encontró registro')*/ 
    }

  },
};
</script>

<style>
</style>
