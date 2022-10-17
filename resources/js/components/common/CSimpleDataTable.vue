<template>
  <div>
    <v-data-table
      dense
      :headers="headers"
      :items="records"
      :loading="loading_submit"
      loading-text="Cargando..."
      class="elevation-1"
      :height="height ? height : 'auto'"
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
          :items="[
            { text: 6, value: 6 },
            { text: 9, value: 9 },
            { text: 15, value: 15 },
            { text: 'Todos', value: -1 },
          ]"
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
export default {
  props: {
    apiResource: String,
    alterApiResource: String,
    donwload: { type: Boolean, default: false },
    headers: {
      type: Array,
      required: true,
    },
    filters: {
      type: Object,
      required: false,
    },
    height: {
        type: String,
        required: false,
    }
  },
  data() {
    return {
      loading_submit: false,
      records: [],
      pagination: { per_page: 15 },
    };
  },
  computed: {
    showDownload: {
      get() {
        return this.donwload;
      },
      set(val) {
        this.$emit("update:donwload", val);
      },
    },
  },
  created() {},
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
    async getRecordsByFilter(newSearch = false) {
      if (newSearch) {
        this.pagination.current_page = 1;
      }
      this.loading_submit = true;
      await this.getRecords();
      this.loading_submit = false;
    },
    getRecords() {
      let url = `/${this.apiResource}/records?`;
      if (this.alterApiResource) {
        url = `${this.alterApiResource}?`;
      }
      return new Form()
        .get(`${url}${this.getQueryParameters()}`)
        .then(({ data }) => {
          this.records = data.data;
          if (data.meta) {
            this.pagination = data.meta;
            this.pagination.per_page = parseInt(data.meta.per_page);
          } else {
            this.pagination = data;
            this.pagination.per_page = parseInt(data.per_page);
          }
          this.loading_submit = false;
          this.showDownload = data.data.length > 0;
        });
    },
    getQueryParameters() {
      return QueryString.stringify({
        page: this.pagination.current_page,
        per_page: this.pagination.per_page,
        ...this.filters,
      });
    },
  },
};
</script>
