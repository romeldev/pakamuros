<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" max-width="50rem">
      <v-card>
        <v-card-title>
          <h6>REGISTRO DE ACTIVIDADES</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-container style="max-width: 600px">
            <v-timeline dense clipped>
              <v-timeline-item
                fill-dot
                v-for="(item, key) in records"
                :key="key"
                :color="item.color"
                large
                :title="item.full_name_user"
              >
                <template v-slot:icon>
                  <span
                    ><b> {{ item.abreviatura }}</b>
                  </span>
                </template>
                <v-row justify="space-between">
                  <v-col cols="7">
                    <v-chip :color="item.color" label small>
                      <b>{{ item.Accion }}</b>
                    </v-chip>
                    <b> {{ item.Descripcion }} </b>
                  </v-col>
                  <v-col class="text-right" cols="5"
                    ><b> {{ item.FechaCreacion }} </b>
                  </v-col>
                </v-row>
              </v-timeline-item>
            </v-timeline>
          </v-container>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="error" @click="close()" :loading="searchValues.busy">
            Cerrar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: {
    showModal: { type: Boolean, default: false },
    idOrden: { type: Number / String, required: true },
    url: { type: String },
  },
  data: () => ({
    searchValues: new Form({
      idOrden: null,
    }),
    records: new Array(),
  }),
  watch: {
    showModal(val) {
      if (val == true) {
        this.searchValues.reset();
        this.searchValues.idOrden = this.idOrden;
        this.getRecords();
      }
    },
  },
  mounted() {},
  methods: {
    async getRecords() {
      this.records = [];
      this.searchValues
        .get(
          `/laboratorio/activity-log/orden/records?${this.getQueryParameters()}`
        )
        .then(({ data }) => {
          this.records = data.data;
        });
    },
    getQueryParameters() {
      return QueryString.stringify({
        ...this.searchValues.data(),
      });
    },
    close() {
      this.$emit("update:showModal", false);
      this.searchValues.reset();
    },
    pass(item) {
      console.log(item);
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
  },
};
</script>

<style>
</style>
