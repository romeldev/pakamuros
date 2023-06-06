<template>
    <div>
        Tiempo transcurrido  {{ $datediff(fecha1, fecha2)}}
        Tiempo transcurrido  {{ $datediff(fecha1, null, 'hours')}}
    </div>
</template>

<script>
export default {
    data() {
        return {
            fecha1: this.$moment().subtract(3, 'days'),
            fecha2: this.$moment(),
        }
    },
}
</script>

<style>

</style>
