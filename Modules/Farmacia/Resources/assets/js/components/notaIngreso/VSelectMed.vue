<template>
  <MyAutocomplete
    v-model="selectedItem"
    :loading="form.busy"
    :items="items"
    :search-input.sync="valueCmp"
    dense
    ref="prodRef"
    class="mx-4"
    flat
    hide-no-data
    hide-details
    outlined
    return-object
    item-value="Codigo"
    item-text="Descripcion"
    :filter="customFilter"
    :canClear="canClear"
    placeholder="CODIGO|MEDICAMENTO"
  >
    <template #append>
      <v-btn
        v-if="isNull(value)"
        icon
        dark
        color="primary"
        :disabled="readonly"
        tabindex="-1"
      >
        <v-icon>mdi-cloud-search-outline</v-icon>
      </v-btn>
      <v-btn
        v-else
        icon
        dark
        color="error"
        @click="clickClear()"
        :disabled="readonly"
        tabindex="-1"
      >
        <v-icon>mdi-close</v-icon>
      </v-btn>
    </template>
    <template #append-outer>
      <slot name="append-outer"></slot>
    </template>
    <template #item="{ item }">
      <v-list-item
        class="row-hover"
        @mousedown.prevent
        @click="clickItem(item, null)"
      >
        <v-list-item-content>
          <div class="d-flex justify-space-between">
            <span>{{ `${item.Codigo} | ${item.Descripcion}` }}</span>
            <div>
              <v-chip
                label
                :color="item.SaldoFarm > 0 ? 'success' : 'error'"
                small
              >
                STK: {{ item.SaldoFarm }}
              </v-chip>
              <v-chip
                label
                :color="item.StockGeneral > 0 ? 'success' : 'error'"
                small
              >
                STK.GEN: {{ item.StockGeneral }}
              </v-chip>
              <v-chip label small> S/.{{ item.PrecioDistribucion }} </v-chip>
            </div>
          </div>
          <div v-if="item == lastItem">
            <div v-if="form.busy">
              <v-progress-linear
                indeterminate
                color="green"
              ></v-progress-linear>
            </div>
            <div
              v-if="form.page != form.last_page"
              v-observe-visibility="visibilityChanged"
            ></div>
          </div>
        </v-list-item-content>
      </v-list-item>
    </template>
  </MyAutocomplete>
</template>

<script>
export default {
  model: { prop: "value", event: "input" },
  props: {
    tipoPrecioNiNs: { default: null },
    title: { type: String, default: "Producto" },
    readonly: { type: Boolean, default: false },
    value: { type: String, default: null },
    search: { type: Boolean, default: false },
    top: { type: Boolean, default: false },
    IdFarmacia: { type: Number },
  },

  data: () => ({
    menu: false,
    canClear: true,
    index: null,
    selectedItem: null,
    form: new Form({
      search: null,
      page: 1,
      itemsPerPage: 30,
      last_page: 1,
    }),
    items: [],
    searchTimeout: null,
  }),

  computed: {
    valueCmp: {
      get: function () {
        return this.value;
      },
      set: function (newValue) {
        this.$emit("input", newValue);
      },
    },
    lastItem() {
      return this.items[this.items.length - 1];
    },
  },
  watch: {
    value: {
      handler(value) {
        this.onSearch();
      },
    },
    menu: {
      handler(value) {
        if (!value) {
          this.clear();
        }
      },
    },
  },

  methods: {
    customFilter(item, queryText, itemText) {
      const text = queryText.toLowerCase();
      return (
        (item.Codigo && item.Codigo.toLowerCase().includes(text)) ||
        (item.Descripcion && item.Descripcion.toLowerCase().includes(text))
      );
    },
    visibilityChanged(isVisible, entry) {
      if (isVisible) {
        this.getRecords(false);
      }
    },

    async onSearch() {
      if (!this.search) return;
      this.menu = true;
      this.selectedItem = null;
      this.form.page = 1;
      this.form.search = this.value;
      if (this.isNull(this.value)) {
        this.items = [];
        return;
      }
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      await this.$nextTick();
      this.searchTimeout = setTimeout(() => {
        this.getRecords();
      }, 300);
    },

    async focus() {
      await this.$nextTick();
      this.$refs.prodRef.focus();
    },
    getParameters() {
      return {
        ...this.form.data(),
        service: "medicamentosNiFarm",
        tipoPrecioNiNs: this.tipoPrecioNiNs,
        IdFarmacia: this.IdFarmacia,
      };
    },
    async getRecords(reset = true) {
      if (this.form.busy || !this.menu) return;
      try {
        if (reset) {
          this.form.page = 1;
          this.form.last_page = 1;
          this.items = [];
        } else {
          this.form.page++;
        }
        let params = this.getParameters();
        const { data } = await this.form.get("/farmacia/common", { params });
        this.form.last_page = data.meta.last_page;
        if (data.data.length > 0) {
          this.items.push(...data.data);
        }
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.searchTimeout = null;
      }
    },
    async clickItem(item, idx) {
      this.$emit("click:item", item);
      await this.$nextTick();
      this.canClear = true;
      this.menu = false;
    },
    clear() {
      this.items = [];
    },
    clickClear() {
      this.canClear = true;
      this.valueCmp = null;
      this.selectedItem = null;
      this.$emit("click:clear");
      this.clear();
    },
  },
};
</script>

<style scoped>
/* .rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
} */

.scrollable-list {
  height: 300px;
  /* Ajusta esta altura según tus necesidades */
  overflow-y: auto;
}

.row-selected {
  background-color: #06bffd;
}

.row-hover:hover {
  background-color: #e3f2fd;
}
</style>
