<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <v-card-title>
        <div class="row">
          <div class="col-md-9">
            <v-tabs v-model="tab" center-active>
              <v-tab>EPSON (80MM)</v-tab>
              <v-tab>START (76MM)</v-tab>
            </v-tabs>
          </div>
          <div class="col-md-3">
            <v-btn outlined color="primary" @click="print()">
              <v-icon>mdi-printer</v-icon>IMPRIMIR
            </v-btn>
          </div>
        </div>
      </v-card-title>
      <v-card-text>
        <iframe
          type="application/pdf"
          id="printf"
          name="printf"
          :title="title"
          frameborder="0"
          :style="`overflow: hidden; height: ${height}; width: 100%`"
          width="100%"
          height="500px"
          :src="url_formatted"
        >
        </iframe>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "200mm" },
    height: { type: String, default: "50rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  data: () => ({
    tab: 0,
    showModal: false,
    url: null,
    log: null,
  }),
  computed:{
    fmt(){
      return this.tab == 0 ? '80' : '76';
    },
    url_formatted(){
      return this.url + '/' + this.fmt;
    }
  },
  methods: {
    open(url, log = null) {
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
