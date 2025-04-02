<template>
    <div>
        <Estancias ref="Estancias"/>
    </div>
</template>

<script>

//import Estancias from '../../components/Estancia/Index.vue'
import Estancias from '../../../../../../Emergencia/Resources/assets/js/components/Estancia/Index.vue'


import {mapState} from 'vuex'

export default {
    components: {
        Estancias
    },
}
</script>

<style>

</style>
