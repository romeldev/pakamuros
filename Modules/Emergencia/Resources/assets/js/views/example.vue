<template>

<div>
    <Alta  ref="Alta"/>
</div>

</template>

<script>
import Alta from './../components/Alta/Index.vue'

export default {
    components: {
        Alta
    },

    mounted() {
        // this.$refs.Alta.openForm(373302)
        this.$refs.Alta.openForm(373328)
    },
}
</script>

<style>

</style>
