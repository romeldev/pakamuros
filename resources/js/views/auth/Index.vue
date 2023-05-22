<template>
  <div>
    <v-alert
      border="left"
      colored-border
      color="deep-purple accent-4"
      elevation="2"
    >
      SU SESSION A CADUCADO, ACTUALZIAR LA PAGINA E INICIAR SESSION.
    </v-alert>
  </div>
</template>

<script>
export default {
  components: {
  },
  data: () => ({
    tab: 0,
  }),
  watch: {},
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {},
};
</script>

<style>
</style>
