<template>
    <div>
        <v-btn x-small outlined
            color="info"
            v-for="(item, key) in items"
            :key="key"
            @click="$emit('click:crud', {action: 'show', item})"
        >
            {{ item.Hora }}
        </v-btn>
    </div>
</template>

<script>
export default {
    props: {
        items: { type: Array, default: () => [] },
    },

    data() {
        return {

        }
    },

    methods: {

    }
}
</script>

<style>

</style>
