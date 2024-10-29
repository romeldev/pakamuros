<template>
  <v-card>
    <v-card-title class="d-flex py-2">
          <v-icon left>{{ icon }}</v-icon>
          <b class="mt-1">{{ title }}</b>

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
    </v-card-title>
    <v-divider class="ma-0"></v-divider>
    <v-card-text>
        <!-- <v-row v-if="isVisible"> -->
        <v-row dense>
            <v-col cols="6" sm="3" md="3">
                <v-select  label="Periodo" :items="meta.periodoOptions" v-model="form.IdPeriodoProgramacion"
                            hide-details dense outlined clearable @change="getData()">
                </v-select>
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
            <v-col cols="12" sm="12" md="12" class="mb-2">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    hide-default-footer
                    :items-per-page="itemsPerPage"
                    class="mt-2 elevation-2 rounded"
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
    <!-- <v-card-actions>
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
    </v-card-actions> -->

  </v-card>

</template>
<script>


export default {

  data() {
    return {
      icon: "mdi-calendar-cursor",
      title: "Programación",
      loading: false,
      // isVisible: false,  Controla la visibilidad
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
        { text: "Periodo", value: "PeriodoProgramacion", align: "center" },
        { text: "Departamento", value: "DenominacionDepartamento", align: "center" },
        { text: "UPS", value: "DenominacionUps", align: "center" },
        { text: "Consultorio", value: "DenominacionServicio", align: "center" },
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
        { text: "UPS", value: "DenominacionUps" },
        { text: "Consultorio", value: "DenominacionServicio" },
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
    // toggleVisibility() {
    //   this.isVisible = !this.isVisible; // Cambia la visibilidad
    // },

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
