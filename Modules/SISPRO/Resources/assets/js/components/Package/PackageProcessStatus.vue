<template>
    <v-chip
        v-if="status"
        :dark="status.dark"
        :color="status.color"
        label small
    >{{ status.label }}</v-chip>
</template>

<script>
export default {

    props: {
        code: {
            type: undefined,
        },
    },

    data() {
        return {
            semaforo: [
                {
                    code: 1,
                    color: "#00FF00",
                    label: "Recepcionado",
                },
                {
                    code: 2,
                    color: "#7F00FF",
                    label: "Validación de catálogo",
                    dark: true,
                },
                {
                    code: 3,
                    color: "#FF8934",
                    label: "Consolidacion en DB",
                },
                {
                    code: 4,
                    color: "#00FFFF",
                    label: "Aplicación RC",
                },
                {
                    code: 5,
                    color: "#0000FF",
                    label: "Aplicación RV",
                    dark: true,
                },
            ]
        }
    },

    computed: {
        status() {
            return this.semaforo.find((item) => item.code === this.code);
        }
    }
}
</script>

<style>

</style>
