<template>
    <div>
        <VentasList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <VentasForm ref="formRef" @event:success="(item, action) => success(item, action)" />
    </div>
</template>

<script>
import VentasList from "@moduleFarm/components/ventas/VentasList.vue"
import VentasForm from "@moduleFarm/components/ventas/VentasForm.vue"
export default {
    components: {
        VentasList,
        VentasForm
    },
    methods: {
        async success(item, action) {
            if (action === "delete") return;
            this.$refs.listRef.getData(false)
            this.$refs.listRef.ticket(item)
            await this.$nextTick();
            // this.$refs.listRef.onPrint('direct')

        }
    }
}
</script>

<style></style>
