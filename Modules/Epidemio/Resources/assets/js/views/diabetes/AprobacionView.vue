<template>
    <Aprobacion />
</template>

<script>
import Aprobacion from '@moduleEpi/components/diabetes/aprobacion/Aprobacion.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Aprobacion,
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
