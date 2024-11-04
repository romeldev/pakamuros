<template>
    <v-card outlined class="mx-2 my-1">
    <v-card-title>
      <v-row>
        <v-col cols="12" class="d-flex">
          <v-icon left>{{ icon }}</v-icon
          >{{ title }}
          <v-spacer></v-spacer>
          <v-btn color="primary" small rounded @click="clickCrud()">
            <v-icon left>mdi-plus</v-icon>
            Nuevo
          </v-btn>
        </v-col>
      </v-row>
    </v-card-title>
    <v-card-text class="px-0 py-0">
      <v-data-table
        :headers="headers"
        :items="items"
        :loading="loading"
        disable-sort
        disable-filtering
        hide-default-footer
        :items-per-page="itemsPerPage"
        mobile-breakpoint="0"
      >
       <template v-slot:[`item.FechaInicio`]="{item}">
          <template v-if="item.FechaInicio">
              {{$moment(item.FechaInicio).format('DD/MM/YYYY')}}
          </template>  
       </template> 
       <template v-slot:[`item.FechaCierre`]="{item}">
          <template v-if="item.FechaCierre">
              {{$moment(item.FechaCierre).format('DD/MM/YYYY')}}
          </template>  
       </template> 
       
       <template v-slot:[`item.actions`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item )">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>  

      </v-data-table>
    </v-card-text>
    <v-card-actions>
      <div style="width: 180px">
        <v-select
          dense
          outlined
          v-model="itemsPerPage"
          :items="[10, 25, 50, 100]"
          label="Registros por pagina"
          hide-details="auto"
          @change="getData()"
        ></v-select>
      </div>
      <v-pagination
        class="mx-auto"
        v-model="page"
        :length="pageCount"
        total-visible="10"
        @input="getData()"
      ></v-pagination>
    </v-card-actions>
  </v-card>
</template>
<script>
export default {
  data() {
    return {
      icon: "mdi-calendar",
      title: "Gestión de Periodos",
      loading: false,
      form: new Form({
        IdPeriodoProgramacion: null,
        BuscarPor: "Descripcion",
        BuscarTexto: null,
      }),

      headers: [
        { text: "Año", value: "Anio" },
        { text: "Mes", value: "Mes" },
        { text: "Inicio", value: "FechaInicio" },
        { text: "Cierre", value: "FechaCierre" },
        { text: "Estado", value: "Abierto" },
        { text: "Operaciones", value: "actions", width: 100, align: "center" },
      ],

      items: [],
      page: 1,
      pageCount: 0,
      itemsPerPage: 10,
      pageOptions: [10, 25, 50, 100],
      filtros: [
        { text: "Año", value: "Anio" },
        { text: "Mes", value: "Mes" }
      ],
    };
  },

  mounted() {
    this.getData();
  },
  methods: {
    clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },
    async getData() {
     try {
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/programacion/periodos", {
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
    test(item) {
      console.log(item);
    },
    updateItem({action, item}){
            
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPeriodoProgramacion==item.IdPeriodoProgramacion)
                this.items.splice(index, 1, item)                                
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdPeriodoProgramacion==item.IdPeriodoProgramacion)
                this.items.splice(index, 1)
            }else{
                this.getData()
            }
        },       
   
  },
};
</script>