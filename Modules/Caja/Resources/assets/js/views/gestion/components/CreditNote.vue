<template>
  <div class="row">
    <div class="col-md-6"></div>
    <div class="col-md-6">
        <Document ref="refCDoc"></Document>
    </div>
  </div>
</template>

<script>
import Document from "./Document";
export default {
    components: {
        Document,
    },
    methods: {
        open(url) {
            this.$nextTick(() => {
                this.$refs.refCDoc.open(url);
            });
        },
    },

}
</script>

<style>

</style>
