<template>
    <v-card>
        {{ item }}
    </v-card>
</template>

<script>

export default {
    props: {
        item: {
            type: Object,
            default: () => ({})
        }
    }
}
</script>

<style>

</style>
