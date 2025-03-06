<template>
    <Complicacion />
</template>

<script>
import Complicacion from '@moduleEpi/components/diabetes/complicacion/Complicacion.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Complicacion,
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
