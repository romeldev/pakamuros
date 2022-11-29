<template>
    <div>
        <!-- <AtencionDashboard /> -->
        <Alta ref="Alta" />
    </div>
</template>

<script>

// import AtencionDashboard from './../components/Atencion/Dashboard.vue'

import Alta from './../components/Alta/Index.vue'

export default {
    components: {
        // AtencionDashboard,
        Alta,
    },

    mounted() {

        this.$nextTick(() => {
            this.$refs.Alta.openForm(373403)
        })
    }

}
</script>

<style>

</style>