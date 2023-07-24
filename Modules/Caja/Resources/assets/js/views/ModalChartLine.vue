<template>
    <v-dialog v-model="dialog">
        <ChartLine></ChartLine>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        dialog: false,
    }),
}
</script>

<style></style>
