<template>
    <v-row dense>
        <v-col cols="12">
            <List @click:crud="(act, data) => $refs.FormRef?.open(act, data)" ref="ListRef" :readonly="readonly" />
            <Form ref="FormRef" @event:success="(event, data) => $refs.ListRef?.update(event, data)"
                :readonly="readonly" />
        </v-col>
    </v-row>
</template>

<script>
import List from '@moduleEnfermeria/components/Kardex/intervenciones/IntervencionesList.vue';
import Form from '@moduleEnfermeria/components/Kardex/intervenciones/IntervencionesForm.vue';
import { mapGetters } from 'vuex';
export default {
    components: {
        List,
        Form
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
