<template>
    <v-row dense>
        <v-col cols="12">
            <List @click:crud="(act, data) => $refs.FormRef?.open(act, data)" ref="ListRef" />
            <Form ref="FormRef" @event:success="(event, data) => $refs.ListRef?.update(event, data)" />
        </v-col>
    </v-row>
</template>

<script>
import List from '@moduleEnfermeria/components/Kardex/interconsultas/InterconsultasList.vue';
import Form from '@moduleEnfermeria/components/Kardex/interconsultas/InterconsultasForm.vue';
export default {
    components: {
        List,
        Form
    },
    methods: {
        clickSolucion(IdMedicamento){
            this.$refs.adminFormRef.form.IdMedicamento = IdMedicamento;
            this.$refs.adminListRef.IdMedicamento = IdMedicamento;
        }
    }

}
</script>
