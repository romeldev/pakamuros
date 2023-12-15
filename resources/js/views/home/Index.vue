<template>
  <div>
    <v-tabs fixed-tabs background-color="success" dark v-model="tab">
      <v-tab>PAKAMUROS SOFT | Ver. 7.3.9  </v-tab>

      <!-- <v-tab>REGISTROS DE SISTEMA PAKAMUROS - ESCRITORIO</v-tab> -->

    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
          <log-sgh></log-sgh>
      </v-tab-item>
      
      <!-- <v-tab-item>
          <log-sgp></log-sgp>      
        </v-tab-item> -->

    </v-tabs-items>
  </div>
</template>

<script>
import LogSgh from './Log.vue';
import LogSgp from './LogSgp.vue';
export default {
  components: {
    LogSgh,
    LogSgp,
  },
  data: () => ({
    tab: 0,
  }),
  watch: {
  },
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {

  },
};
</script>

<style>
</style>
