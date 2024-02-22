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
      <v-divider></v-divider>
      <v-row>
        <v-col class="flex" md="3">
          <v-select  label="Periodo" :items="meta.periodoOptions" v-model="form.IdPeriodoProgramacion"
                        hide-details dense outlined clearable @change="getData()"></v-select>
        </v-col>
        <v-col class="flex" md="3">
          <v-autocomplete label="Departamento" :items="meta.departamentoOptions" v-model="form.IdDepartamento"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
        </v-col>
        <v-col class="flex" md="3">
          <v-autocomplete label="Ups" :items="meta.upsDepartamentoHospitalOptions" v-model="form.IdUps"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
        </v-col>
        <v-col class="flex" md="3">
          <v-autocomplete label="Servicio" :items="meta.servicioOptions" v-model="form.IdEspecialidad"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
        </v-col>
      </v-row>
      <v-divider></v-divider>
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
        <template v-slot:[`item.DenominacionUps`]="{ item }">
          {{ item.DenominacionUps | capitalize }}
        </template>

        <template v-slot:[`item.DenominacionServicio`]="{ item }">
          {{ item.DenominacionServicio | capitalize }}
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
                <v-list-item-title>Ver</v-list-item-title>
              </v-list-item>
              <v-list-item @click="clickCrud('edit', item)">
                <v-list-item-title>Editar</v-list-item-title>
              </v-list-item>
              <!-- <v-list-item @click="clickCrud('reprogramar', item)">
                <v-list-item-title class="text--lighten-2"
                  >Reprogramar</v-list-item-title>
              </v-list-item> -->
              <v-list-item @click="clickCrud('delete', item)">
                <v-list-item-title class="error--text"
                  >Eliminar</v-list-item-title>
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
      icon: "mdi-clipboard-check",
      title: "Gestión de la Programación",
      loading: false,
      form: new Form({
        IdPeriodoProgramacion:null,
        IdDepartamento:null,        
        IdUps:null,
        IdEspecialidad: null,
        IdTipoServicio2:null,
        BuscarPor: "Servicio",
        BuscarTexto: null,
      }),
      meta:{
        departamentoOptions:[],
        periodoOptions:[],
        servicioOptions:[],
        upsDepartamentoHospitalOptions:[],
      },
      headers: [
        { text: "Periodo", value: "PeriodoProgramacion" },
        { text: "Departamento", value: "DenominacionDepartamento" },
        { text: "Ups", value: "DenominacionUps" },
        { text: "Servicio", value: "DenominacionServicio" },
        { text: "Programaciones", value: "Programaciones" },
        { text: "Operaciones", value: "actions", width: 100, align: "center" },
      ],
      loadedMeta:false,
      items: [],
      page: 1,
      pageCount: 0,
      itemsPerPage: 10,
      pageOptions: [10, 25, 50, 100],
      filtros: [
        { text: "Departamento", value: "DenominacionDepartamento" },
        { text: "Ups", value: "DenominacionUps" },
        { text: "Servicio", value: "DenominacionServicio" },
      ],
    };
  },

  mounted() {
    if (!this.loadedMeta) this.getMeta();
    this.getData();
  },
  methods: {
    clickCrud(action = "create", item = null) {
      this.$emit("click:crud", { action, item });
    },

    async getData() {
      try {
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/programacion/programacionServicio", {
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
    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = { service: "getMetaSelectVisorForm" };
        const { data } = await this.form.get("/programacion/common", {
          params,
        });
        this.meta = data;
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }

    },
    test(item) {
      console.log(item);
    },
    updateItem({ action, item }) { 
      this.getData();
    },

  },
};
</script>