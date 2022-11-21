<template>
    <div>
        <!-- <Alta  ref="Alta"/> -->

        <VisitasMedicas ref="VisitasMedicas"
            :IdAtencion="373346"
            :IdServicio="245"
            :IdMedico="112"
        />

        <!-- <AtencionDiagnosticos ref="AtencionDiagnosticos"
            :IdAtencion="373346"
            :IdClasificacion="7"
        /> -->
    </div>
</template>

<script>
// import Alta from './../components/Alta/Index.vue'
import VisitasMedicas from './../components/VisitaMedica/Index.vue'
// import AtencionDiagnosticos from './../components/AtencionDiagnostico/Index.vue'

export default {
    components: {
        // Alta,
        VisitasMedicas,
        // AtencionDiagnosticos,
    },

    mounted() {
        // this.$refs.Alta.openForm(373328)
        this.$refs.VisitasMedicas.getData()
        // this.$refs.AtencionDiagnosticos.getData()
    },
}
</script>

<style>

</style>
