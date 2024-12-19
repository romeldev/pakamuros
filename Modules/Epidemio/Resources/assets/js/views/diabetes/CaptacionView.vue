<template>
    <Captacion />
</template>

<script>
import Captacion from '@moduleEpi/components/diabetes/captacion/Captacion.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Captacion,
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
