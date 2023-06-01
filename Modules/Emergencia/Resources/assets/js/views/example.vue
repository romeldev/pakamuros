<template>
    <div>
        vacunado: {{ vacunado }}
        <v-checkbox3 v-model="vacunado"></v-checkbox3>
    </div>
</template>

<script>
export default {
    data() {
        return {
            vacunado: 'SadsfI'
        }
    }
}
</script>

<style>

</style>