<template>
  <!-- <v-row justify="center"> -->
    <v-dialog
      v-model="showModal"
      :persistent="persistent"
      :fullscreen="fullscreen"
      :max-width="width"
    >
      <v-card>
        <v-card-title>
          <div>{{ title }}</div>
          <v-spacer></v-spacer>
          <v-btn outlined color="primary" @click="print()">
            <v-icon>mdi-printer</v-icon>IMPRIMIR
          </v-btn>
        </v-card-title>
        <v-card-text class="pb-0">
          <!--<embed
            :src="url"
            type="application/pdf"
            style="overflow: hidden; height: 500px; width: 100%"
            height="400px"
            width="100%"
          />-->
          <iframe
            type="application/pdf"
            id="printf"
            name="printf"
            :title="title"
            frameborder="0"
            :style="`overflow: hidden; height: ${height}; width: 100%`"
            :height="height"
            width="100%"
            :src="url"
          >
          </iframe>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  <!-- </v-row> -->
</template>

<script>
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "850px" },
    height: { type: String, default: "100%" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  data: () => ({
    showModal: false,
    url: null,
    log: null,
  }),
  methods: {
    openModal(url, log = null) {
      this.url = url;
      if (log != null) {
        this.log = log;
      }
      this.showModal = true;
    },
    close() {
      this.showModal = false;
    },
    print() {
      this.$emit("printed");
      window.frames["printf"].print();
    },
  },
};
</script>

<style>
</style>
