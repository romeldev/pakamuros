<template>
    <Laboratorio />
</template>

<script>
import Laboratorio from '@moduleEpi/components/diabetes/laboratorio/Laboratorio.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Laboratorio,
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => { vm.setPrevRoute(from) });
    },
    methods: {
        ...mapMutations({
            setPrevRoute: "epidemio/diabetes/SET_PREV_ROUTE",
        }),
    },
}
</script>

<style></style>
