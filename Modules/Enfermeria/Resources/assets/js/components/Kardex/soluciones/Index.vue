<template>
    <v-row dense>
        <v-col cols="12">
            <SolucionesList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef" @click:row="clickSolucion($event)" />
            <SolucionesForm ref="solFormRef" @event:success="(event, data) => $refs.solListRef?.update(event, data)" />
        </v-col>
        <v-col cols="12">
            <AdminList @click:crud="(act, data) => $refs.adminFormRef?.open(act, data)" ref="adminListRef" />
            <AdminForm ref="adminFormRef" @event:success="(event, data) => $refs.adminListRef?.update(event, data)" />
        </v-col>
    </v-row>
</template>

<script>
import SolucionesList from './SolucionesList.vue';
import SolucionesForm from './SolucionesForm.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
export default {
    components: {
        SolucionesList,
        SolucionesForm,
        AdminList,
        AdminForm
    },
    methods: {
        clickSolucion(IdSolucion){
            this.$refs.adminFormRef.form.IdSolucion = IdSolucion;
            this.$refs.adminListRef.IdSolucion = IdSolucion;
        }
    }

}
</script>

<style></style>
