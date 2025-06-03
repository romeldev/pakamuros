<template>
    <div class="ma-3">
        <v-btn @click="$refs.ConsentimientoTDPHC.open({

        })">Open</v-btn>

        <ConsentimientoTDPHC ref="ConsentimientoTDPHC" />
    </div>
</template>

<script>
import ConsentimientoTDPHC from '@moduleRepositorio/components/Consentimiento/ConsentimientoTDPHC.vue';
export default {
    components: {
        ConsentimientoTDPHC,
    },

    data() {
        return {

        }
    },

    methods: {

    }
}
</script>

<style>

</style>