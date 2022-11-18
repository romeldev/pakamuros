<template>
    <div>
        <!-- <Alta  ref="Alta"/> -->
        <VisitasMedicas ref="VisitasMedicas" />
    </div>
</template>

<script>
import Alta from './../components/Alta/Index.vue'
import VisitasMedicas from './../components/VisitaMedica/Index.vue'

export default {
    components: {
        Alta,
        VisitasMedicas,
    },

    mounted() {
        // this.$refs.Alta.openForm(373328)
        this.$refs.VisitasMedicas.openForm(373328)
    },
}
</script>

<style>

</style>
