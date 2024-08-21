<template>
  <v-card outlined>
    <v-card-subtitle class="d-flex py-2">
      <v-icon left>{{ icon }}</v-icon>
      <b class="mt-1">{{ title }}</b>
    </v-card-subtitle>
    <v-card-text>
      <v-row dense>
        <v-col cols="12">
          <v-select
            dense
            outlined
            label="Procedimiento Propuesto"
            hide-details="auto"
            :items="meta['tiposRiesgos']"
            v-model="form.IdTipoRiesgo"
            :error="form.errors.has('IdTipoRiesgo')"
            :error-messages="form.errors.get('IdTipoRiesgo')"
            :readonly="readonly"
          />
        </v-col>
        <v-col cols="12">
          <v-switch
            inset
            v-model="form.Apto"
            class="fix-switch"
            :label="form.Apto ? 'APTO' : 'NO APTO'"
            hide-details="auto"
            :error="form.errors.has('Apto')"
            :error-messages="form.errors.get('Apto')"
            :style="`background: ${color}`"
          ></v-switch>
        </v-col>
      </v-row>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  props: {
    readonly: { type: Boolean },
    form: { type: Object },
  },
  data: () => ({
    icon: "mdi-file-account-outline",
    title: "RIESGO",
    meta: [],
  }),
  computed: {
    color() {
      if (!this.meta["tiposRiesgos"] || !this.form.IdTipoRiesgo) return "";
      let tipo = this.meta["tiposRiesgos"].find(
        (item) => item.value == this.form.IdTipoRiesgo
      );
      return tipo.color;
    },
  },
  created() {
    this.getMeta();
  },
  methods: {
    async getMeta() {
      try {
        let params = { service: "metaRQCardio" };
        let { data } = await axios.get("/cqx/common", { params });
        this.meta = data;
      } catch (error) {
        this.$toast2("error", error);
      }
    },
  },
};
</script>
<style scoped>
.fix-switch {
  margin-top: 0px;
}

.fix-switch >>> label {
  margin-bottom: 0px;
}

@media (min-width: 600px) {
  .fix-switch {
    margin-top: 0px;
    margin-left: 10px;
  }
}
</style>
