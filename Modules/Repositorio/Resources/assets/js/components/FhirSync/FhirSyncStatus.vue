<template>
    <v-chip
        label
        outlined
        small
        v-if="_status"
        :color="_status.color"
    >{{ _status.text }}</v-chip>
</template>

<script>
export default {
    props: {
        text: {
            type: String,
        },
    },
    data() {
        return {
            statusOptions: [
                { value: 'pending', text: 'PENDIENTE', color: 'grey darken-1', icon: null },
                { value: 'processing', text: 'PROCESANDO', color: 'info', icon: null },
                { value: 'success', text: 'ENVIADO', color: 'success', icon: null },
                { value: 'failed', text: 'ERROR', color: 'error', icon: null },
            ]
        }
    },

    computed: {
        _status() {
            return this.statusOptions.find(option => option.value === this.text) || { text: 'DESCONOCIDO', color: '', icon: null };   
        }
    },
}
</script>