<template>
    <Tratamiento />
</template>

<script>
import Tratamiento from '@moduleEpi/components/diabetes/tratamiento/Tratamiento.vue';
import { mapMutations } from "vuex";
export default {
    components: {
        Tratamiento,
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
