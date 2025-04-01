<template>
    <div>
        <SSOPList @click:crud="$refs.formRef?.openForm($event)" ref="listRef" />
        <SSOPForm ref="formRef" @submited="$refs.listRef?.getData()" />
    </div>
</template>

<script>
import SSOPList from "@moduleCQX/components/SSOP/SSOPList.vue"
//import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
//import SSOPForm from "../../js/components/Programacion/ProgramacionForm.vue"
import SSOPForm from "@moduleCQX/components/Programacion/ProgramacionForm.vue"
export default {
    components: {
        SSOPList,
        SSOPForm,
    },
}
</script>

<style></style>
