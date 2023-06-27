<template>
    <v-card flat>
        <v-toolbar elevation="0">
            <v-app-bar-nav-icon @click.stop="hiddeCab = !hiddeCab"></v-app-bar-nav-icon>
            <v-toolbar-title>CENTRO QUIRURGICO - PROGRAMACIÓN DE SALAS | <strong>{{ fechaFmt }}</strong></v-toolbar-title>
            <v-spacer></v-spacer>
        </v-toolbar>
        <v-card-text class="pt-0">
            <v-row dense no-gutters>
                <v-col v-show="!hiddeCab" cols="4" md="2">
                    <SOPProgramacionCabView @click:row="selected"></SOPProgramacionCabView>
                </v-col>
                <v-col :cols="hiddeCab ? 12 : 8" :md="hiddeCab ? 12 : 10">
                    <SOPProgramacionList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" :cabId="id">
                    </SOPProgramacionList>
                    <SOPProgramacionForm ref="formRef"></SOPProgramacionForm>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapGetters } from "vuex";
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
    data: () => ({
        hiddeCab: false,
    }),
    computed: {
        ...mapGetters({
            fechaFmt: "cqx/sopp/GET_FECHA_FMT",
        }),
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
