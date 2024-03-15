<template>
    <div>
        <v-btn @click="$refs.Firma.open()">FIRMAR</v-btn>
        <Firma ref="Firma" />
    </div>
</template>

<script>

import Firma from './Firma.vue'

export default {
    components: {
        Firma,
    },

    data() {
        return {
            
        }
    },

    methods: {
        
    },
}
</script>

<style>

</style>