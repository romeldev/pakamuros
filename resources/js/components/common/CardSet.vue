<template>
    <fieldset>
        <legend style="width: auto; margin: 0 1rem;" >
            <!-- <v-card-subtitle>hola</v-card-subtitle> -->
            {{ title }}
        </legend>
        <slot></slot>
    </fieldset>
</template>

<script>
export default {
    props: {
        title: { type: String }
    }
}
</script>

<style scoped>
    fieldset {
        padding:0 !important;
        border-radius: 5px;
        border-color: '#E0E0E0';
        box-shadow: none !important;
    }

    legend {
        font-size: 14px;
    }
</style>