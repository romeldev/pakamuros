<template>
  <div>
    <v-card class="elevation-0">
      <v-card-title>
        <h6>REGISTRO DE ACTIVIDADES</h6>
      </v-card-title>
      <v-card-text class="pb-0" style="max-height: 75vh; overflow-y: auto">
        <v-container style="max-width: 600px">
          <v-timeline clipped>
            <v-timeline-item
              v-for="(item, key) in records"
              :key="key"
              :color="item.color"
              :title="item.full_name_user"
              small
            >
              <template v-slot:opposite>
                <span :class="`headline font-weight-bold`">{{
                  item.FechaCreacion
                }}</span>
              </template>
              <div class="py-4">
                <h2
                  :class="`headline font-weight-light mb-4 ${item.color}--text`"
                >
                  {{ `REALIZO [${item.Accion}] EN [${item.Tabla}]` }}
                </h2>
                <div>
                  {{ item.Detalle }}
                </div>
              </div>
            </v-timeline-item>
          </v-timeline>
          <infinite-loading @infinite="getRecords"></infinite-loading>
        </v-container>
      </v-card-text>
    </v-card>
  </div>
</template>

<script>
export default {
  data: () => ({
    records: new Array(),
    form: new Form({
      page: 1,
      per_page: 20,
    }),
  }),
  watch: {},
  mounted() {
    // this.getRecords();
  },
  methods: {
    async getRecords($state) {
      try {
        const { data } = await this.form.post(`/me/activity-log`);
        if (data.data.data.length === 0) {
          $state?.complete();
          return;
        }
        this.form.page = data.data.current_page;
        this.records.push(...data.data.data);
        $state.loaded();
      } catch (error) {
        this.$toast2("error", error);
      }
      //   this.activities.post(`/me/activity-log`).then(({ data }) => {
      //     if (data.data.data.length) {
      //       this.activities.page += 1;
      //       this.records.push(...data.data.data);
      //       $state.loaded();
      //     } else {
      //       $state.complete();
      //     }
      //     //this.records = data.data;
      //   });
    },
    getQueryParameters() {
      return QueryString.stringify({
        ...this.searchValues.data(),
      });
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
