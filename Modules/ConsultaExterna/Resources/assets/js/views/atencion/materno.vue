<template>
  <v-row>
    <v-col cols="12" sm="6">
      <AtencionPrenatal :IdAtencion="atencion.IdAtencion" />
    </v-col>
    <v-col cols="12" sm="6">
      <Popq />
    </v-col>
  </v-row>
</template>

<script>
import AtencionPrenatal from "../../components/Prenatal/AtencionPrenatal.vue";
import Popq from "../../components/Prenatal/Popq.vue";
import { mapState } from "vuex";
export default {
  components: {
    AtencionPrenatal,
    Popq,
  },

  computed: {
    ...mapState({
      atencion: (state) => state.externa.atencion.atencion,
    }),
  },
};
</script>
<style>
</style>