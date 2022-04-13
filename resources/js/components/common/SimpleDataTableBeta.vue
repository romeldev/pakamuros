<template>
  <div>
    <v-data-table
      dense
      :headers="headers"
      :items="records"
      :loading="loading_submit"
      loading-text="Cargando..."
      class="elevation-1"
      disable-pagination
      :hide-default-footer="true"
    >
      <template
        v-for="head in headers"
        v-slot:[`item.${head.value}`]="{ item }"
      >
        <slot :name="head.value" :item="item">{{ item[head.value] }}</slot>
      </template>
    </v-data-table>
    <div class="mt-3">
      <div style="width='10rem;'">
        <v-select
          v-model="pagination.per_page"
          :items="[3, 6, 9]"
          outlined
          dense
          hide-details
          :disabled="loading_submit"
          style="width: 8rem !important"
          label="Items por pagina"
          @change="handlePageSizeChange"
        ></v-select>
      </div>
      <div style="width='20rem;'">
        <v-pagination
          :disabled="loading_submit"
          @current-change="getRecords"
          @input="handlePageChange"
          v-model="pagination.current_page"
          :length="pagination.last_page"
          total-visible="7"
        ></v-pagination>
      </div>
    </div>
  </div>
</template>
<style>
.font-custom {
  font-size: 15px !important;
}
</style>
<script>
import moment from "moment";
import queryString from "query-string";

export default {
  props: {
    resource: String,
    headers: {
      type: Array,
      required: true,
    },
    filters: {
      type: Array,
      required: true,
    },
  },
  data() {
    return {
      loading_submit: false,
      records: [],
      pagination: { per_page: 6 },
      form: {},
    };
  },
  computed: {},
  created() {
    this.initForm();
    //this.getRecords();
  },
  async mounted() {
    await this.getRecordsByFilter();
  },
  methods: {
    async handlePageChange(value) {
      this.page = value;
      await this.getRecordsByFilter();
    },
    async handlePageSizeChange(size) {
      this.pagination.per_page = size;
      this.pagination.current_page = 1;
      await this.getRecordsByFilter();
    },
    initForm() {
      this.form = {
        period: "month",
        date_start: moment().format("YYYY-MM-DD"),
        date_end: moment().format("YYYY-MM-DD"),
        month_start: moment().format("YYYY-MM"),
        month_end: moment().format("YYYY-MM"),
        inventario_id: null,
        nombre_item: null,
        almacen_id: null,
        inventario_origen_id: null,
        inventario_destino_id: null,
      };
    },
    async getRecordsByFilter(newSearch = false) {
      if (newSearch) {
        this.pagination.current_page = 1;
      }
      this.loading_submit = await true;
      await this.getRecords();
      this.loading_submit = await false;
    },
    getRecords() {
      return axios
        .get(`/${this.resource}/records?${this.getQueryParameters()}`)
        .then(({ data }) => {
          this.records = data.data;
          this.pagination = data;
          this.pagination.per_page = parseInt(data.per_page);
          this.loading_submit = false;
        });
    },
    getQueryParameters() {
      return queryString.stringify({
        page: this.pagination.current_page,
        per_page: this.pagination.per_page,
        ...this.form,
      });
    },
  },
};
</script>
