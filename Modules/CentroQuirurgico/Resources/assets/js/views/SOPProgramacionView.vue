<template>
    <v-row>
        <v-col cols="4" md="3">
            <SOPProgramacionCabView @click:row="test"></SOPProgramacionCabView>
        </v-col>
        <v-col cols="8" md="9">
            <SOPProgramacionList></SOPProgramacionList>
        </v-col>
    </v-row>
</template>

<script>
import SOPProgramacionCabView from "@moduleCQX/views/SOPProgramacionCabView";
import SOPProgramacionList from "@moduleCQX/components/SOPProgramacion/SOPProgramacionList";
import SOPProgramacionForm from "@moduleCQX/components/SOPProgramacion/SOPProgramacionForm";
export default {
    components: {
        SOPProgramacionCabView,
        SOPProgramacionList,
        SOPProgramacionForm,
    },
    methods:{
        test(data){
            console.log(data);
        }
    }
};
</script>
