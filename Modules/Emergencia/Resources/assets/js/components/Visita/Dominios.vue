<template>
    <v-card>
        {{ catalogoDominios }}
    </v-card>
</template>

<script>
export default {
    props: {
        catalogoDominios: { type: Array, default: () => [] }
    },
}
</script>

<style>

</style>
