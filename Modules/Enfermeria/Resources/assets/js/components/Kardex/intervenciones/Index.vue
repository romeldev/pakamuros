<template>
    <v-row dense>
        <v-col cols="12">
            <IntervencionesList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef"
                @click:row="clickItem($event)" :readonly="readonly" />
            <IntervencionesForm ref="solFormRef" @event:success="(event, data) => $refs.solListRef?.update(event, data)"
                :readonly="readonly" />
        </v-col>
        <v-col cols="12">
            <AdminList @click:crud="(act, data) => $refs.adminFormRef?.open(act, data)" ref="adminListRef"
                :readonly="readonly" />
            <AdminForm ref="adminFormRef" @event:success="(event, data) => $refs.adminListRef?.update(event, data)"
                :readonly="readonly" />
        </v-col>
    </v-row>
</template>

<script>
import IntervencionesList from './IntervencionesList.vue';
import IntervencionesForm from './IntervencionesForm.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
import { mapGetters } from 'vuex';
export default {
    components: {
        IntervencionesList,
        IntervencionesForm,
        AdminList,
        AdminForm
    },
    computed: {
        ...mapGetters({
            readonly: 'enfermeria/kardex/readonlySeguimientoActual',
        }),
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
