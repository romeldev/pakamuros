<template>
    <v-row dense>
        <v-col cols="12">
            <SolucionesList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef"
                @click:row="clickSolucion($event)" :readonly="readonly" />
            <SolucionesForm ref="solFormRef" @event:success="(event, data) => $refs.solListRef?.update(event, data)"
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
import SolucionesList from './SolucionesList.vue';
import SolucionesForm from './SolucionesForm.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
import { mapState, mapGetters } from 'vuex';
export default {
    components: {
        SolucionesList,
        SolucionesForm,
        AdminList,
        AdminForm
    },
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
        }),
        ...mapGetters({
            readonly: 'enfermeria/kardex/readonlySeguimientoActual',
        }),
    },
    methods: {
        clickSolucion(IdSolucion) {
            this.$refs.adminFormRef.form.IdSolucion = IdSolucion;
            this.$refs.adminListRef.IdSolucion = IdSolucion;
        }
    }

}
</script>

<style></style>
