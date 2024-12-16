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
            label="Nivel de Riesgo"
            hide-details="auto"
            :items="meta['planesAnestesicos']"
            v-model="form.IdPlanAnestesico"
            :error="form.errors.has('IdPlanAnestesico')"
            :error-messages="form.errors.get('IdPlanAnestesico')"
            :readonly="readonly"
          />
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
    title: "PLAN ANESTÉSICO",
    meta: [],
  }),
  created() {
    this.getMeta();
  },
  methods: {
    async getMeta() {
      try {
        let params = { service: "metaRQAnestesio" };
        let { data } = await axios.get("/cqx/common", { params });
        this.meta = data;
      } catch (error) {
        this.$toast2("error", error);
      }
    },
  },
};
</script>
