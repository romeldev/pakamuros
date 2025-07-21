<template>
    <div>
        <v-chip
            small label dark
            v-if="!!status.text"
            :color="status.color"
            v-text="status.text"
        ></v-chip>
    </div>
</template>

<script>
export default {
    props: {
        text: {
            type: String,
        }
    },
    data() {
        return {
            statuses: [
                { text: 'ACTIVO', value: 'ACTIVO', color: 'green' },
                { text: 'CANCELADO', value: 'CANCELADO', color: 'red' },

                { text: 'VIGENTE', value: 'VIGENTE', color: 'green' },
                { text: 'SIN COBERTURA', value: 'SIN COBERTURA', color: 'black' },
                { text: 'INACTIVO', value: 'INACTIVO', color: 'red' },
                { text: 'SUSPENDIDO', value: 'SUSPENDIDO', color: 'black' },
                { text: 'LATENTE', value: 'LATENTE', color: 'black' },
                { text: 'RENOVADA', value: 'RENOVADA', color: 'black' },
            ],
        }
    },

    computed: {
        status() {
            return this.statuses.find(s => s.value === this.text) || {}
        }
    },
}
</script>