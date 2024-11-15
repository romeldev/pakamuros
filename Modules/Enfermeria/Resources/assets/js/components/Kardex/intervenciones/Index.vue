<template>
    <v-row dense>
        <v-col cols="12">
            <IntervencionesList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef"
                @click:row="clickItem($event)" />
            <IntervencionesForm ref="solFormRef"
                @event:success="(event, data) => $refs.solListRef?.update(event, data)" />
        </v-col>
        <v-col cols="12">
            <AdminList @click:crud="(act, data) => $refs.adminFormRef?.open(act, data)" ref="adminListRef" />
            <AdminForm ref="adminFormRef" @event:success="(event, data) => $refs.adminListRef?.update(event, data)" />
        </v-col>
    </v-row>
</template>

<script>
import IntervencionesList from './IntervencionesList.vue';
import IntervencionesForm from './IntervencionesForm.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
export default {
    components: {
        IntervencionesList,
        IntervencionesForm,
        AdminList,
        AdminForm
    },
    methods: {
        clickItem(IdIntervencion) {
            this.$refs.adminFormRef.form.IdIntervencion = IdIntervencion;
            this.$refs.adminListRef.IdIntervencion = IdIntervencion;
        }
    }

}
</script>

<style></style>
