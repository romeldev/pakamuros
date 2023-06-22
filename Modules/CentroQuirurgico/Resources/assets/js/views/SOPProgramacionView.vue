<template>
    <v-row dense no-gutters>
        <v-col cols="4" md="2">
            <SOPProgramacionCabView @click:row="selected"></SOPProgramacionCabView>
        </v-col>
        <v-col cols="8" md="10">
            <SOPProgramacionList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" :cabId="id">
            </SOPProgramacionList>
            <SOPProgramacionForm ref="formRef"></SOPProgramacionForm>
        </v-col>
    </v-row>
</template>

<script>
import SOPProgramacionCabView from "@moduleCQX/views/SOPProgramacionCabView";
import SOPProgramacionList from "@moduleCQX/components/SOPProgramacion/SOPProgramacionList";
import SOPProgramacionForm from "@moduleCQX/components/SOPProgramacion/SOPProgramacionForm";
export default {
    props: {
        id: {
            default: null,
        }
    },
    components: {
        SOPProgramacionCabView,
        SOPProgramacionList,
        SOPProgramacionForm,
    },
    methods: {
        selected(item) {
            if (item.id == this.id) return;
            this.$router.replace({
                name: this.$route.name,
                params: { id: item.id },
            });
        }
    }
};
</script>
