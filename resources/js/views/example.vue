<template>
    <div>
        <pre>{{  items }}</pre>
    </div>
</template>

<script>
import { mapGetters } from 'vuex'

export default {

    computed: {
        ...mapGetters({
            items: 'GET_ITEMS',
        }),
    },
}
</script>

<style>

</style>