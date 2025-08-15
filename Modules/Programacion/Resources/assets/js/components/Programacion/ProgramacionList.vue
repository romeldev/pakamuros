<template>
  <v-card class="elevation-0">
    <v-card-title>
          <v-icon left>{{ icon }}</v-icon>
          <b>{{ title }}</b>

          <v-btn small icon color="primary" class="ml-1"
            @click="clickCrud()">
            <v-icon>mdi-plus</v-icon>
          </v-btn>
          <v-spacer></v-spacer>
                <!-- Botón para mostrar/ocultar
                <v-btn text
                    :color="isVisible ? 'error' : 'primary'"
                    @click="toggleVisibility"
                    dark>
                    <v-icon left>{{ isVisible ? 'mdi-minus' : 'mdi-plus' }}</v-icon>
                    {{ isVisible ? 'Ocultar Filtros' : 'Mostrar Filtros' }}
                </v-btn>-->
          <!-- Boton para exportar en excel -->
          <v-btn
            color = "#107D42" dark small
            @click="generateReport()"
            title="Generar Reporte">
            <v-icon>mdi-microsoft-excel</v-icon>
            Exportar
          </v-btn>
    </v-card-title>
    <v-divider class="ma-0"></v-divider>
    <v-card-text>
        <!-- <v-row v-if="isVisible"> -->
        <v-row dense>
            <v-col cols="6" sm="3" md="3">
                <v-autocomplete  label="Periodo" :items="meta.periodoOptions" v-model="form.IdPeriodoProgramacion"
                            hide-details dense outlined clearable @change="getData()">
                </v-autocomplete>
            </v-col>
            <v-col cols="6" sm="3" md="3">
                <v-autocomplete label="Departamento" :items="meta.departamentoOptions" v-model="form.IdDepartamento"
                            hide-details dense outlined clearable @change="getData()">
                </v-autocomplete>
            </v-col>
            <v-col cols="6" sm="3" md="3">
                <v-autocomplete label="UPS" :items="meta.upsDepartamentoHospitalOptions" v-model="form.IdUps"
                            hide-details dense outlined clearable @change="getData()">
                </v-autocomplete>
            </v-col>
            <v-col cols="6" sm="3" md="3">
                <v-autocomplete label="Servicio" :items="meta.servicioOptions" v-model="form.IdEspecialidad"
                            hide-details dense outlined clearable @change="getData()">
                </v-autocomplete>
            </v-col>
            <v-col cols="12" sm="12" md="12" class="mb-2 mt-2">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    hide-default-footer
                    :items-per-page="itemsPerPage"
                    class="elevation-2 rounded"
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
                                <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                                Ver
                                            </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('reprogramar', item)">
                                <v-list-item-title class="warning--text">
                                                    <v-icon small class="warning--text" left>mdi-arrow-u-left-top-bold</v-icon>
                                                    Reprogramar
                                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)">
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
            <v-col cols="12" sm="2" md="2">
                <v-select
                    dense
                    outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Ítems por página"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </v-col>
            <v-col cols="12" sm="10" md="10">
                <v-pagination
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData()"
                ></v-pagination>
            </v-col>
        </v-row>

    </v-card-text>

  </v-card>

</template>
<script>


export default {

  data() {
    return {
      icon: "mdi-calendar-cursor",
      title: "PROGRAMACIÓN",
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
        { text: "Periodo", value: "PeriodoProgramacion", align: "center", width: 160 },
        { text: "Departamento", value: "DenominacionDepartamento", width: 220 },
        { text: "UPS", value: "DenominacionUps", align: "center" },
        { text: "Servicio", value: "DenominacionServicio" },
        { text: "Programaciones", value: "Programaciones", align: "center" },
        { text: "Acciones", value: "actions", width: 100, align: "center" },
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

    generateReport(){
      // Validar campos obligatorios
      if (!this.form.IdPeriodoProgramacion || 
          !this.form.IdDepartamento || 
          !this.form.IdUps || 
          !this.form.IdEspecialidad) {
          
          this.$toast("error", "Debe seleccionar todos los filtros obligatorios.");
          return;
      }

      let query = QueryString.stringify(
        {
          ...this.form.data()
        }
      )
      window.open(`/programacion/turnos/asistencial/excel?${query}`,'_blank')
    }
  },
};
</script>
