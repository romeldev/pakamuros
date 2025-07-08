<template>
    <div>
        <!-- <v-card @contextmenu="show" tile flat> -->
            <v-btn v-for="(registro, key) in items" 
                :key="key"
                color="primary"
                outlined
                x-small
                rounded
                @dblclick="$emit('click:crud', { action: 'delete', item: registro })"
            >
                {{ registro.Hora }}
            </v-btn>
        <!-- </v-card> -->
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
