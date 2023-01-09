<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <Document ref="refDoc"></Document>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapMutations, mapActions, mapState } from "vuex";
import Document from "./Document";
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "200mm" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  components: {
    Document,
  },
  data: () => ({
    showModal: false,
  }),
  methods: {
    open(url) {
      this.showModal = true;
      this.$nextTick(() => {
        this.$refs.refDoc.open(url);
      });
    },
    close() {
      this.showModal = false;
    },
  },
};
</script>

<style>
</style>
