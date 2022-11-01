<template>
    <div>
        <Visitas
            ref="Visitas"
            :IdAtencion="5"
        />
    </div>
</template>

<script>
import Visitas from './../components/Visita/Index.vue'

export default {
    components: {
        Visitas
    },
}
</script>

<style>

</style>
