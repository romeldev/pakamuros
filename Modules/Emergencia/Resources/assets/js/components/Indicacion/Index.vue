<template>
    <IndicacionList
        ref="IndicacionList"
        :IdEvolucion="IdEvolucion"
        :items="items"
        @click:crud="$refs.IndicacionForm.open($event)"
    >
        <template #form>
            <IndicacionForm
                ref="IndicacionForm"
                :IdEvolucion="IdEvolucion"
                @submited="$refs.IndicacionList.updateItem($event)"
                @click:clear="$refs.IndicacionList.handleClearForm()"
            />
        </template>
    </IndicacionList>
</template>

<script>
import IndicacionList from './IndicacionList.vue'
import IndicacionForm from './IndicacionForm.vue'

export default {
    props: {
        items: { type: Array },
        IdEvolucion: { type: Number }
    },

    components: {
        IndicacionList,
        IndicacionForm,
    }
}
</script>

<style>

</style>