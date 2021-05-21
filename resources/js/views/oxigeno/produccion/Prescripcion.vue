<template>
  <v-card>
    <v-card-text class="pb-0">
      <v-data-table
        :headers="headers"
        :items="items"
        :loading="loading"
        loading-text="Cargando..."
        class="elevation-1"
        disable-pagination
        :hide-default-footer="true"
      >
        <template v-slot:top>
          <v-toolbar flat>
            <v-toolbar-title>Producción por red</v-toolbar-title>
            <v-divider class="mx-4" inset vertical></v-divider>
            <v-spacer></v-spacer>
            <v-btn
              depressed
              color="success"
              class="float-right text-xs"
              v-if="can(clave, 'Agregar')"
              :loading="loading"
              @click="show.productionForm = true"
            >
              <i class="fa fa-plus"></i> &nbsp; Registrar
            </v-btn>
          </v-toolbar>
        </template>
        <template v-slot:item.actions="{ item }">
          <v-btn
            :loading="loading"
            title="Ver"
            color="primary"
            fab
            x-small
            dark
            @click="generarGuiaPdf(item)"
          >
            <v-icon>mdi-eye</v-icon>
          </v-btn>
        </template>
      </v-data-table>
      <v-row>
        <v-col cols="4" sm="3">
          <v-select
            v-model="pageSize"
            :items="pageSizes"
            label="Elementos por página"
            @change="handlePageSizeChange"
          ></v-select>
        </v-col>

        <v-col cols="12" sm="9">
          <v-pagination
            v-model="page"
            :length="totalPages"
            total-visible="7"
            next-icon="mdi-menu-right"
            prev-icon="mdi-menu-left"
            @input="handlePageChange"
            class="align-content-end"
          ></v-pagination>
        </v-col>
      </v-row>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  props: { clave: { type: String, required: false, default: "OXPR" } },
  data: () => ({
    page: 1,
    totalPages: 0,
    pageSize: 9,
    pageSizes: [3, 6, 9],
    loading: false,
    items: [],
    headers: [],
    show: {
      productionForm: false,
    },
  }),
  methods: {
    handlePageChange(value) {
      this.page = value;
      this.buscarContenedor();
    },
    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      this.buscarContenedor();
    },
  },
};
</script>

<style>
</style>
