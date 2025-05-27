<template>
    <v-chip
        x-small
        label
        :color="status?.color"
        v-if="status"
    >
        <v-icon small v-if="status.icon">{{ status.icon }}</v-icon>&nbsp;{{ status.label }}
    </v-chip>
</template>

<script>
export default {
    props: {
        statusValue: { type: String, default: "" },
    },

    data() {
        return {
            options: [
                {
                    value: "PENDIENTE",
                    label: "Pendiente",
                    color: "grey lighten-2",
                    // icon: "mdi-clock-outline",
                },
                {
                    value: "PROCESANDO",
                    label: "Procesando",
                    color: "warning",
                    // icon: "mdi-label-variant",
                },
                {
                    value: "OBSERVADO",
                    label: "Observado",
                    color: "error",
                    icon: "mdi-alert",
                },
                {
                    value: "ACEPTADO",
                    label: "Aceptado",
                    color: "success",
                    icon: "mdi-check",
                },
            ],
        };
    },

    computed: {
        status() {
            return (
                this.options.find((x) => x.value == this.statusValue) || null
            );
        },
    },
};
</script>

<style>
</style>
