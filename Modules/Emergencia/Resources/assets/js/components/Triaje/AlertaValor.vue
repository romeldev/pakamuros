<template>
    <span v-if="estado" style="display: block">
        {{title}}:
        <span v-if="estado=='up'" class="red--text">
            <b>Alta</b>
        </span>
        <span v-if="estado=='down'" class="orange--text">
            <b>Bajo</b>
        </span>
    </span>
</template>

<script>
export default {
    props: [ 'title', 'estado' ],
}
</script>

<style>

</style>