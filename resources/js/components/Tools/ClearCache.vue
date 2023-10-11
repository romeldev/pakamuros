<template>
    <v-list-item @click.prevent="onClear()" :disabled="saving">
            <v-list-item-title>
                <v-icon>mdi-broom</v-icon>
                Limpiar cache
            </v-list-item-title>
    </v-list-item>
</template>

<script>
export default {

    data() {
        return {
            saving: false,
        }
    },

    methods: {
        async onClear() {
            try {
                this.saving = true
                const data = await axios.get("/cache/clear")
                this.$toast('info', 'Cache limpiado!')
            } catch (error) {
                console.error(error.message);
                this.$toast('error', 'Error al limpiar cache')
            } finally {
                this.saving = false
                this.$router.replace({ query: null });
                window.location.href = window.location.href;
            }
        },
    }
}
</script>

<style>

</style>
