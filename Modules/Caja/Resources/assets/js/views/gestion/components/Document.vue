<template>
  <v-dialog v-model="showModal" persistent :max-width="dialogWidth">
    <v-card>
      <v-card-title>
        <h6>DOCUMENTO</h6>
      </v-card-title>
      <v-card-text class="pb-0"> </v-card-text>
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
    dialogWidth: { type: String, default: "80rem" },
  },
  data: () => ({
    showModal: false,
  }),
  methods: {
    open(data) {
      this.showModal = true;
    },
    close() {
      this.showModal = false;
    },
  },
};
</script>

<style>
</style>
