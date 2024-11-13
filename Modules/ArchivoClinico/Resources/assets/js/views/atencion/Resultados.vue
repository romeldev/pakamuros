<template>
    <v-row dense>
        <v-skeleton-loader v-if="busy" v-bind="attrs" type="article, list-item-two-line, table-tfoot"
            elevation="0" style="width: 100vw;"></v-skeleton-loader>
        <template v-else v-for="(row, index) in meta.puntosCarga">
            <v-col cols="12" sm="6" :key="index">
                <Resultados :atencion="atencion" :items="atencion.Files" :idPuntoCarga="row.IdPuntoCarga"
                    :title="row.Descripcion.toUpperCase()" :icon="row.Icono" :permissions="permissions" />
            </v-col>
        </template>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Resultados from '@moduleCommon/components/Resultados/Index.vue'
export default {
    components: {
        Resultados
    },
    data: () => ({
        permissions: "KA.RI",
        busy: false,
        meta: {
            puntosCarga: [],
        },
        attrs: {
            class: 'mb-6',
            boilerplate: true,
            elevation: 2,
        },
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
        }),
        readMode() {
            return this.$can('KA.RISC')
        }
    },
    mounted() {
        this.fetchMeta()
    },
    methods: {
        async fetchMeta() {
            try {
                this.busy = true
                let { data } = await this.$fetchCommon('/archivoclinico/common', 'crudRepoInfResultados');
                this.meta = data
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false
            }
        },
    },
}
</script>

<style></style>
