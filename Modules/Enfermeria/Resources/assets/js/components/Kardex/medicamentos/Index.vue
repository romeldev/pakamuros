<template>
    <v-row dense>
        <v-col cols="12">
            <MedicamentosList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef" @click:row="clickSolucion($event)" />
        </v-col>
        <v-col cols="12">
            <AdminList @click:crud="(act, data) => $refs.adminFormRef?.open(act, data)" ref="adminListRef" />
            <AdminForm ref="adminFormRef" @event:success="(event, data) => $refs.adminListRef?.update(event, data)" />
        </v-col>
    </v-row>
</template>

<script>
import MedicamentosList from './MedicamentosList.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
export default {
    components: {
        MedicamentosList,
        AdminList,
        AdminForm
    },
    methods: {
        clickSolucion(IdMedicamento){
            this.$refs.adminFormRef.form.IdMedicamento = IdMedicamento;
            this.$refs.adminListRef.IdMedicamento = IdMedicamento;
        }
    }

}
</script>

<style></style>
