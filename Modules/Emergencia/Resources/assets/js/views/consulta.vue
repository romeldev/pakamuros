<template>
    <div>
        <Consulta
            :IdAtencion="IdAtencion"
            :IdPaciente="IdPaciente"
            ref="Consulta"
        />
    </div>
</template>

<script>

import Consulta from './../components/Consulta/Index.vue'

export default {
    components: {
        Consulta,
    },

    data() {
        return {
            IdAtencion: null,
            IdPaciente: null,
        }
    },

    created(){
        this.IdAtencion = parseInt(this.$route.params.id) || null
        this.IdPaciente = parseInt(this.$route.query.p)
    },

    mounted() {
        this.$refs.Consulta.getData()
    },

    methods: {
        
    }
}
</script>