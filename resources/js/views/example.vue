<template>
    <div class="ma-5">
        <!-- <SearchDx ref="SearchDx" @select="handleSearch"/> -->
        <SearchDistrito ref="SearchDistrito" @select="handleSearch"/>
        <v-btn @click="$refs.SearchDistrito.open()">buscar</v-btn>
    </div>
</template>

<script>
export default {
    mounted() {
        this.$nextTick(() => {
            // this.$refs.SearchDistrito.open()
        })
    },

    methods: {
        handleSearch(data) {
            console.log(data)
        }
    }
}
</script>

<style>

</style>