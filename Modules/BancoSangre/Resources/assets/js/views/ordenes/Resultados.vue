<template>
  <table>
    <thead>
      <tr>
        <th>TEXT</th>
      </tr>
    </thead>
  </table>
</template>

<script>
export default {
  data: () => ({
    form: {
      records: new Array(),
    },
  }),
  mounted() {
    this.getPruebas();
  },
  methods: {
    getPruebas() {
      let url_path = `/bancosangre/resources?${QueryString.stringify(
        this.$route.query
      )}`;
      axios.get(url_path).then(({ data }) => {
        console.log(data);
      });
    },
  },
};
</script>

<style>
</style>
