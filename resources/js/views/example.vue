<template>
    <div>
        <v-btn class="info" @click="openHistoria">abrir historia</v-btn>
    </div>
</template>

<script>
import FuaObservaciones from '@moduleSIS/components/FuaObservacion/Index';
export default {
    components: {
        FuaObservaciones
    },

    data() {
        return {
            loading: false
        }
    },

    mounted() {
        
    },

    methods: {
        async openHistoria() {
            const IdCuenta = '663507'
            try {
                this.loading = true
                const { data } = await this.$axios.get(`/api/fua/${IdCuenta}`)
            } catch (error) {
                console.error(error)
                this.$toast('error', 'Error al abrir la historia')
            } finally {
                this.loading = false 
            }
        }
    }
}
</script>

<style>

</style>