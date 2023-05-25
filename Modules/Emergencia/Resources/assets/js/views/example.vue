<template>
    <div>
        medico:
        <pre>{{ $user().IdMedico }}</pre>
    </div>
</template>

<script>
export default {
    data() {
        return {

        }
    },

    mounted() {
        console.log(this.$user().medico)
    }
}
</script>

<style>

</style>
