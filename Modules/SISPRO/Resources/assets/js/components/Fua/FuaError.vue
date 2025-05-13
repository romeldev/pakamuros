<template>
    <v-alert
        outlined
        type="error"
        dense
        prominent border="left"
        class="mb-0 text-caption pa-0"
        v-if="errors.length > 0"
    >
        <ul v-for="(error, index) in errors" :key="index" class="custom-list">
            <li>{{ error }}</li>
        </ul>
    </v-alert>
</template>

<script>
export default {
    props: {
        errors: {
            type: Array,
            default: () => ([]),
        },
    },
};
</script>

<style scoped>

.custom-list {
    /* list-style-type: none; */
    /* padding-left: 0; */
    margin-bottom: 0 !important;
}

</style>
