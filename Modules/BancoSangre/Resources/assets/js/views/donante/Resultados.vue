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
      this.getPruebas()
  },
  methods: {
    getPruebas() {
        axios.post(`/bancosangre/resources`).then(({data}) => {
            console.log(data)
        })
    },
  },
};
</script>

<style>
</style>
