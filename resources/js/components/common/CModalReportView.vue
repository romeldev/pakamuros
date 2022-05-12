<template>
  <v-row justify="center">
    <v-dialog
      v-model="showModal"
      :persistent="persistent"
      :fullscreen="fullscreen"
      :max-width="width"
    >
      <v-card>
        <v-card-title>
          <div>{{title}}</div>
          <v-spacer></v-spacer>
          <v-btn outlined color="primary" @click="print()">
            <v-icon>mdi-printer</v-icon>IMPRIMIR
          </v-btn>
        </v-card-title>
        <v-card-text class="pb-0">
          <!--<embed
            :src="url"
            type="application/pdf"
            height="400px"
            width="100%"
          />-->
          <iframe
            type="application/pdf"
            id="printf"
            name="printf"
            :title="title"
            frameborder="0"
            height="100%"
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
  </v-row>
</template>

<script>
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "850px" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  data: () => ({
    showModal: false,
    url: null,
  }),
  methods: {
    openModal(url) {
      this.url = url;
      this.showModal = true;
    },
    close() {
      this.showModal = false;
    },
    print() {
      window.frames["printf"].print();
    },
  },
};
</script>

<style>
</style>
