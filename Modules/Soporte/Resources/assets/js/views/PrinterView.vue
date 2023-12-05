<template>
    <div>
        <PrinterList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <PrinterForm ref="formRef" @event:success="$refs.listRef?.getData()" />
    </div>
</template>

<script>
import PrinterList from "@moduleSoporte/components/printers/PrinterList.vue"
import PrinterForm from "@moduleSoporte/components/printers/PrinterForm.vue"
export default {
    components: {
        PrinterList,
        PrinterForm
    },
}
</script>

<style></style>
