<template>

    <div>
        <v-chip v-if="_status"
            small
            label
            :color="_status.color"
            :outlined="true"
        >
            <v-icon left small>{{ _status.icon }}</v-icon>
            {{ _status.text }}
        </v-chip>
    </div>
</template>

<script>
export default {
    props: {
        text: {
            type: String,
        },
    },

    computed: {
        _status() {
            switch (this.text) {
                case "PENDING":
                    return {
                        icon: "mdi-clock-time-four-outline",
                        text: "PENDIENTE",
                        color: "info",
                    }
                case "PROCESSING":
                    return {
                        icon: "mdi-transfer-right",
                        text: "PROCESANDO",
                        color: "warning",
                    }
                case "SENT":
                    return {
                        icon: "mdi-check-bold",
                        text: "ENVIADO",
                        color: "success",
                    }
                case "ERROR":
                    return {
                        icon: "mdi-alert-circle",
                        text: "ERROR",
                        color: "error",
                    }
                default:
                    return null
            }
        }
    }
}
</script>

<style>

</style>
