<template>
  <v-card outlined>
    <v-card-subtitle class="d-flex py-2">
      <v-icon left>{{ icon }}</v-icon>
      <b class="mt-1">{{ title }}</b>
    </v-card-subtitle>
    <v-card-text>
      <v-row dense>
        <v-col cols="12">
          <v-textarea
            dense
            outlined
            rows="3"
            background-color="grey lighten-3"
            hide-details="auto"
            v-model="form.Indicaciones"
            :error="form.errors.has('Indicaciones')"
            :error-messages="form.errors.get('Indicaciones')"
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
    title: "INDICACIONES",
    meta: [],
  }),
  computed: {},
  created() {},
  methods: {},
};
</script>
