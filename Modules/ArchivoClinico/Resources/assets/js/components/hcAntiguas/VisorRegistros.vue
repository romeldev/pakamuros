
import Vue from 'vue';
<template>
    <HCVisorFiles :id="id"></HCVisorFiles>
</template>

<script>
import HCVisorFiles from "@moduleArchivo/components/common/HCVisorFiles.vue";
export default {
    props: {
        id: {
            type: String / Number,
            default: null,
        },
    },
    components: {
        HCVisorFiles,
    },
}
</script>

<style></style>
