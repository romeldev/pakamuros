<template>
    <div>
        <SeleccionList @click:crud="(act, data) => openForm(act, data)" ref="listRef" />
        <!-- <SeleccionForm ref="formRef" @event:success="$refs.listRef?.getData(false)" /> -->
    </div>
</template>

<script>
import SeleccionList from "@moduleBS/components/seleccion/SeleccionList.vue"
// import SeleccionForm from "@moduleBS/components/seleccion/SeleccionForm.vue"
export default {
    components: {
        SeleccionList,
        // SeleccionForm
    },
    methods: {
        openForm(act, data) {
            this.$router.push({ name: "bs.seleccion.form", params: { action: act, id: data?.id } });
        }
    }
}
</script>

<style></style>
