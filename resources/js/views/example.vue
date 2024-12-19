<template>

    <div class="ma-3">

        <v-btn @click="openHuella">huella</v-btn>
        <Huella @capture="handleCapture" ref="Huella"/>
    </div>
</template>

<script>

import ChatExample from '../components/ChatExample.vue';
import Huella from '../components/example/Huella.vue';

export default {
    components: {
        ChatExample,
        Huella,
    },

    methods: {
        openHuella() {
            this.$refs.Huella.open()
        },

        handleCapture(data) {
            console.log('handleCapture', data)
        }
    }
}
</script>

<style>

</style>