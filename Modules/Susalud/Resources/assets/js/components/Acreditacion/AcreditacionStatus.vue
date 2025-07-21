<template>
    <div>
        <v-chip
            small label dark
            v-if="!!status.text"
            :color="status.color"
            v-text="status.text"
            :title="title"
        ></v-chip>
    </div>
</template>

<script>
export default {
    props: {
        text: {
            type: String,
        },
        title: {
            type: String,
        },
    },
    data() {
        return {
            statuses: [
                { text: 'PENDIENTE', value: 'PENDIENTE', color: 'blue' },
                { text: 'AUTORIZADA', value: 'AUTORIZADA', color: 'green' },
                { text: 'ERROR', value: 'ERROR', color: 'red' },
                { text: 'CANCELADO', value: 'CANCELADO', color: 'grey' },
            ],
        }
    },

    computed: {
        status() {
            return this.statuses.find(s => s.value === this.text) || {}
        }
    },

    methods: {
      
    }
}
</script>