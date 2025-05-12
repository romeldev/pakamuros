<template>
    <v-chip
        v-if="status != null"
        :color="status.color"
        label
        outlined
        small
    >
        <v-icon left small>{{ status.icon }}</v-icon>
        {{ status.text }}
    </v-chip>
</template>

<script>
export default {
    props: {
        value: {
            type: String,
            default: () => []
        }
    },

    data() {
        return {
            statusOptions: [
                { value: 'PROCESANDO', text: 'PROCESANDO', color: 'info', icon: 'mdi-sync' },
                { value: 'ERROR', text: 'ERROR', color: 'error', icon: 'mdi-alert-circle-outline' },
                { value: 'FINALIZADO', text: 'FINALIZADO', color: 'success', icon: 'mdi-check' },
            ],
        }
    },

    computed: {
        status() {
            return this.statusOptions.find(option => option.value === this.value) || null;
        }
    },
}
</script>

<style>

</style>
