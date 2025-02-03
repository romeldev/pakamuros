<template>
    <v-row dense>
        <v-col cols="12">
            <MedicamentosList @click:crud="(act, data) => $refs.solFormRef?.open(act, data)" ref="solListRef"
                @click:row="clickSolucion($event)" :readonly="readonly" />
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
import MedicamentosList from './MedicamentosList.vue';
import AdminList from './administracion/AdministracionList.vue';
import AdminForm from './administracion/AdministracionForm.vue';
import { mapGetters } from 'vuex';
export default {
    components: {
        MedicamentosList,
        AdminList,
        AdminForm
    },
    computed: {
        ...mapGetters({
            readonly: 'enfermeria/kardex/readonlySeguimientoActual',
        }),
    },
    methods: {
        clickSolucion(IdMedicamento) {
            this.$refs.adminFormRef.form.IdMedicamento = IdMedicamento;
            this.$refs.adminListRef.IdMedicamento = IdMedicamento;
        }
    }

}
</script>

<style></style>
