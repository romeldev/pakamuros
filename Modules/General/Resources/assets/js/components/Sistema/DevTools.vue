<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-btn @click="getPublicIp()" :loading="loadingPubliIp" text color="info">
                <v-icon left>mdi-earth</v-icon>
                OBTENER IP PUBLICA
            </v-btn>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-incognito',
            title: 'DEV TOOLS',
            loadingPubliIp: false,
        }
    },

    methods: {
        async getPublicIp() {
            try {
                this.loadingPubliIp = true
                const { data } = await axios.get('/common?service=getPublicIp')
                this.$toast('success', `IP Publica ${data.data.ip}`)
            } catch (error) {
                this.$toast('error', 'Error al obtener la IP publica')
            } finally {
                this.loadingPubliIp = false
            }
        }
    }
}
</script>

<style>

</style>