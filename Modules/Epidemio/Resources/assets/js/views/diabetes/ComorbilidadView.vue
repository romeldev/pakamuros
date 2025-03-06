<template>
    <Comorbilidad />
</template>

<script>
import Comorbilidad from '@moduleEpi/components/diabetes/comorbilidad/Comorbilidad.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Comorbilidad,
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
